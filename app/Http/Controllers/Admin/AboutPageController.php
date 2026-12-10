<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class AboutPageController extends Controller
{
    public function edit(Request $request): View
    {
        abort_unless($request->user()?->is_admin, 403);

        $page = AboutPage::find(1);

        return view('admin.about.edit', compact('page'));
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->is_admin, 403);

        $imageRules = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'intro' => ['nullable', 'string', 'max:10000'],
            'is_published' => ['required', 'boolean'],
            'banner_image' => $imageRules,
            'banner_alt' => ['nullable', 'string', 'max:255'],
            'remove_banner' => ['sometimes', 'boolean'],

            'sections' => ['sometimes', 'array'],
            'sections.*' => ['required', 'array:id,heading,body,image,image_alt'],
            'sections.*.id' => ['nullable', 'uuid', 'distinct'],
            'sections.*.heading' => ['required', 'string', 'max:255'],
            'sections.*.body' => ['nullable', 'string', 'max:10000'],
            'sections.*.image' => $imageRules,
            'sections.*.image_alt' => ['nullable', 'string', 'max:255'],
        ]);

        $uploadedPaths = [];
        $obsoletePaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                &$uploadedPaths,
                &$obsoletePaths
            ) {
                $page = AboutPage::query()->lockForUpdate()->find(1) ?? new AboutPage();
                $previousSections = collect($page->sections ?? [])->keyBy('id');
                $oldBanner = $page->banner_image;

                if ($request->hasFile('banner_image')) {
                    $page->banner_image = $this->storeImage(
                        $request->file('banner_image'),
                        'about/banners',
                        $uploadedPaths
                    );
                } elseif ($request->boolean('remove_banner')) {
                    $page->banner_image = null;
                }

                if ($oldBanner && $oldBanner !== $page->banner_image) {
                    $obsoletePaths[] = $oldBanner;
                }

                $sections = [];

                foreach ($validated['sections'] ?? [] as $index => $section) {
                    $id = $section['id'] ?? null;

                    if ($id !== null && !$previousSections->has($id)) {
                        throw ValidationException::withMessages([
                            "sections.$index.id" => 'This section has changed. Refresh the editor and try again.',
                        ]);
                    }

                    $previous = $id === null ? [] : $previousSections->get($id);
                    $image = $previous['image'] ?? null;

                    if (isset($section['image'])) {
                        $image = $this->storeImage(
                            $section['image'],
                            'about/sections',
                            $uploadedPaths
                        );
                    }

                    $sections[] = [
                        'id' => $id ?? (string) Str::uuid(),
                        'heading' => $section['heading'],
                        'body' => $section['body'] ?? null,
                        'image' => $image,
                        'image_alt' => $section['image_alt'] ?? null,
                    ];
                }

                // Remove images that belonged to deleted or replaced sections.
                $oldImages = $previousSections->pluck('image')->filter()->all();
                $currentImages = array_column($sections, 'image');
                $obsoletePaths = array_merge(
                    $obsoletePaths,
                    array_diff($oldImages, $currentImages)
                );

                $page->id = 1;
                $page->title = $validated['title'];
                $page->intro = $validated['intro'] ?? null;
                $page->is_published = $request->boolean('is_published');
                $page->banner_alt = $page->banner_image
                    ? ($validated['banner_alt'] ?? null)
                    : null;
                $page->sections = $sections;
                $page->save();
            });
        } catch (Throwable $exception) {
            if ($uploadedPaths) {
                Storage::disk('public')->delete($uploadedPaths);
            }

            throw $exception;
        }

        if ($obsoletePaths) {
            Storage::disk('public')->delete(array_values(array_unique($obsoletePaths)));
        }

        return redirect()
            ->route('admin.about.edit')
            ->with('success', 'About Us saved successfully.');
    }

    private function storeImage(
        UploadedFile $file,
        string $directory,
        array &$uploadedPaths
    ): string {
        $path = $file->store($directory, 'public');

        if ($path === false) {
            throw new RuntimeException('Unable to store the uploaded image.');
        }

        $uploadedPaths[] = $path;

        return $path;
    }
}