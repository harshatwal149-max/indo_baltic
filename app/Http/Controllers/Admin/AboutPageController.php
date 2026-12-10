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

        $imageRules = [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
        ];

        $validated = $request->validate([

            // Page settings
            'title' => ['required', 'string', 'max:255'],
            'is_published' => ['required', 'boolean'],

            // Banner settings
            'banner_heading' => ['nullable', 'string', 'max:255'],
            'banner_subtitle' => ['nullable', 'string', 'max:2000'],
            'banner_image' => $imageRules,
            'banner_alt' => ['nullable', 'string', 'max:255'],
            'remove_banner' => ['sometimes', 'boolean'],

            // Introduction settings
            'intro_subtitle' => ['nullable', 'string', 'max:255'],
            'intro_heading' => ['nullable', 'string', 'max:255'],
            'intro' => ['nullable', 'string', 'max:50000'],
            'intro_image' => $imageRules,
            'intro_image_alt' => ['nullable', 'string', 'max:255'],
            'remove_intro_image' => ['sometimes', 'boolean'],

            // Dynamic sections
            'sections' => ['sometimes', 'array'],

            'sections.*' => [
                'required',
                'array:id,subtitle,heading,body,image,image_alt,image_position,remove_image',
            ],

            'sections.*.id' => ['nullable', 'uuid', 'distinct'],
            'sections.*.subtitle' => ['nullable', 'string', 'max:255'],
            'sections.*.heading' => ['required', 'string', 'max:255'],
            'sections.*.body' => ['nullable', 'string', 'max:50000'],
            'sections.*.image' => $imageRules,
            'sections.*.image_alt' => ['nullable', 'string', 'max:255'],
            'sections.*.image_position' => ['nullable', 'in:left,right'],
            'sections.*.remove_image' => ['sometimes', 'boolean'],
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
                $page = AboutPage::query()
                    ->lockForUpdate()
                    ->find(1) ?? new AboutPage();

                $previousSections = collect(
                    $page->sections ?? []
                )->keyBy('id');

                /*
                |--------------------------------------------------------------------------
                | Banner Image
                |--------------------------------------------------------------------------
                */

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

                /*
                |--------------------------------------------------------------------------
                | Introduction Image
                |--------------------------------------------------------------------------
                */

                $oldIntroImage = $page->intro_image;

                if ($request->hasFile('intro_image')) {
                    $page->intro_image = $this->storeImage(
                        $request->file('intro_image'),
                        'about/introduction',
                        $uploadedPaths
                    );
                } elseif ($request->boolean('remove_intro_image')) {
                    $page->intro_image = null;
                }

                if (
                    $oldIntroImage &&
                    $oldIntroImage !== $page->intro_image
                ) {
                    $obsoletePaths[] = $oldIntroImage;
                }

                /*
                |--------------------------------------------------------------------------
                | Dynamic Content Sections
                |--------------------------------------------------------------------------
                */

                $sections = [];

                foreach ($validated['sections'] ?? [] as $index => $section) {

                    $id = $section['id'] ?? null;

                    if (
                        $id !== null &&
                        !$previousSections->has($id)
                    ) {
                        throw ValidationException::withMessages([
                            "sections.$index.id" =>
                                'This section has changed. Refresh the editor and try again.',
                        ]);
                    }

                    $previous = $id === null
                        ? []
                        : $previousSections->get($id);

                    $image = $previous['image'] ?? null;

                    // Upload or replace section image
                    if (isset($section['image'])) {
                        $image = $this->storeImage(
                            $section['image'],
                            'about/sections',
                            $uploadedPaths
                        );
                    } elseif (!empty($section['remove_image'])) {
                        $image = null;
                    }

                    $sections[] = [
                        'id' => $id ?? (string) Str::uuid(),

                        'subtitle' => $section['subtitle']
                            ?? $previous['subtitle']
                            ?? null,

                        'heading' => $section['heading'],

                        'body' => $section['body'] ?? null,

                        'image' => $image,

                        'image_alt' => $image
                            ? ($section['image_alt'] ?? null)
                            : null,

                        'image_position' => $section['image_position']
                            ?? $previous['image_position']
                            ?? 'right',
                    ];
                }

                /*
                |--------------------------------------------------------------------------
                | Remove Unused Section Images
                |--------------------------------------------------------------------------
                */

                $oldImages = $previousSections
                    ->pluck('image')
                    ->filter()
                    ->all();

                $currentImages = array_column(
                    $sections,
                    'image'
                );

                $obsoletePaths = array_merge(
                    $obsoletePaths,
                    array_diff($oldImages, $currentImages)
                );

                /*
                |--------------------------------------------------------------------------
                | Save Page Settings
                |--------------------------------------------------------------------------
                */

                $page->id = 1;
                $page->title = $validated['title'];

                // Banner content
                $page->banner_heading = $request->exists('banner_heading')
                    ? ($validated['banner_heading'] ?? null)
                    : $page->banner_heading;

                $page->banner_subtitle = $request->exists('banner_subtitle')
                    ? ($validated['banner_subtitle'] ?? null)
                    : $page->banner_subtitle;

                $page->banner_alt = $page->banner_image
                    ? ($validated['banner_alt'] ?? null)
                    : null;

                // Introduction content
                $page->intro_subtitle = $request->exists('intro_subtitle')
                    ? ($validated['intro_subtitle'] ?? null)
                    : $page->intro_subtitle;

                $page->intro_heading = $request->exists('intro_heading')
                    ? ($validated['intro_heading'] ?? null)
                    : $page->intro_heading;

                $page->intro = $validated['intro'] ?? null;

                $page->intro_image_alt = $page->intro_image
                    ? (
                        $request->exists('intro_image_alt')
                            ? ($validated['intro_image_alt'] ?? null)
                            : $page->intro_image_alt
                    )
                    : null;

                // Dynamic sections
                $page->sections = $sections;

                // Publish status
                $page->is_published = $request->boolean(
                    'is_published'
                );

                $page->save();

                // Do not delete images still used by the page.
                $activePaths = array_filter(array_merge(
                    [
                        $page->banner_image,
                        $page->intro_image,
                    ],
                    $currentImages
                ));

                $obsoletePaths = array_diff(
                    $obsoletePaths,
                    $activePaths
                );
            });

        } catch (Throwable $exception) {

            if ($uploadedPaths) {
                Storage::disk('public')->delete(
                    $uploadedPaths
                );
            }

            throw $exception;
        }

        /*
        |--------------------------------------------------------------------------
        | Delete Old Images After Successful Save
        |--------------------------------------------------------------------------
        */

        if ($obsoletePaths) {
            Storage::disk('public')->delete(
                array_values(
                    array_unique($obsoletePaths)
                )
            );
        }

        return redirect()
            ->route('admin.about.edit')
            ->with('success', 'About Us saved successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Image Upload Helper
    |--------------------------------------------------------------------------
    */

    private function storeImage(
        UploadedFile $file,
        string $directory,
        array &$uploadedPaths
    ): string {
        $path = $file->store($directory, 'public');

        if ($path === false) {
            throw new RuntimeException(
                'Unable to store the uploaded image.'
            );
        }

        $uploadedPaths[] = $path;

        return $path;
    }
}
