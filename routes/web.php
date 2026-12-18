<?php

use App\Models\JobPost;
use App\Models\News;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::get('/', function () {
    $latestNews = News::published()
        ->orderByDesc('published_at')
        ->orderByDesc('id')
        ->limit(4)
        ->get();

    return view('home', compact('latestNews'));
})->name('home');

Route::get('/philosophy', function () {
    return view('philosophy');
})->name('philosophy');

Route::get('/business', function () {
    return view('business');
})->name('business');

Route::get('/company-profile', function () {
    return view('company-profile');
})->name('company-profile');

Route::get('/recruit', function () {
    $jobPosts = JobPost::published()
        ->orderByDesc('published_at')
        ->orderByDesc('id')
        ->get();
    $jobDepartments = $jobPosts
        ->groupBy(fn (JobPost $jobPost) => $jobPost->department ?: 'その他')
        ->sortKeys();

    return view('recruit', compact('jobPosts', 'jobDepartments'));
})->name('recruit');

Route::get('/recruit/jobs/{slug}', function (string $slug) {
    $jobPost = JobPost::published()
        ->where('slug', $slug)
        ->firstOrFail();
    $applicationUrl = $jobPost->application_url
        ? Str::sanitizeUrl($jobPost->application_url)
        : null;

    return view('recruit.jobs.show', compact('jobPost', 'applicationUrl'));
})->name('recruit.jobs.show');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/news', function () {
    $newsItems = News::published()
        ->orderByDesc('published_at')
        ->orderByDesc('id')
        ->paginate(10)
        ->withQueryString();

    return view('news.index', compact('newsItems'));
})->name('news.index');

Route::get('/news/{slug}', function (string $slug) {
    $news = News::published()
        ->where('slug', $slug)
        ->firstOrFail();

    return view('news.show', compact('news'));
})->name('news.show');

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy-policy');
