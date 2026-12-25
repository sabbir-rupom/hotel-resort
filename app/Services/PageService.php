<?php

namespace App\Services;

use App\Models\Faq;
use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Models\Page;
use App\Models\PageContent;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;

class PageService
{
    public function __construct(public string $page) {}

    public function find(): View|Factory|false
    {
        if (empty($this->page)) {
            return false;
        }

        [$protectedPages, $customPages] = $this->getPages();

        if ($customPages && $customPages->contains($this->page)) {
            $page = Page::active()->find($customPages->search($this->page));

            if (! $page) {
                Cache::forget('custom_pages');

                return false;
            }

            return view('frontend.pages.custom-page', [
                'pageContent' => PageContent::where([
                    'language' => currentLang(),
                    'page_id' => $page->id,
                ])->first(),
                'page' => $page,
            ]);
        } elseif ($protectedPages && $protectedPages->contains($this->page)) {
            return $this->getProtectedPage();
        }

        return false;
    }

    private function getPages(): array
    {
        return [
            Cache::rememberForever('protected_pages', function () {
                return Page::select('id', 'slug')->active()->default()->get()->pluck('slug', 'id');
            }),
            Cache::rememberForever('custom_pages', function () {
                return Page::select('id', 'slug')->active()->notDefault()->get()->pluck('slug', 'id');
            }),
        ];
    }

    private function getProtectedPage(): View|Factory|false
    {
        switch ($this->page) {
            case 'gallery':
                return view('frontend.pages.gallery', [
                    'galleries' => Gallery::orderBy('title')->get()->pluck('title', 'id'),
                    'images' => GalleryImage::orderBy('serial')->get(),
                ]);
            case 'faq':
                return view('frontend.pages.faq', [
                    'faqs' => Faq::select('id', 'question', 'answer')
                        ->where('language', currentLang())
                        ->orderBy('serial')
                        ->get(),
                ]);
            case 'contact':
                return view('frontend.pages.contact');
        }

        return false;
    }
}
