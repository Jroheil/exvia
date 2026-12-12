<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

// Blog listing + Persian-slug single posts
Route::get('/blog', [PageController::class, 'show'])
    ->defaults('page', 'blog')
    ->name('blog');

Route::get('/blog/{slug}', [PageController::class, 'blogPost'])
    ->where('slug', '.+')
    ->name('blog.post');

// Project details with Persian slugs
Route::get('/projects/{slug}', [PageController::class, 'projectDetail'])
    ->where('slug', '.+')
    ->name('project.show');

// Old theme URLs → clean redirects
Route::get('{file}.html', [PageController::class, 'legacyHtml'])
    ->where('file', '[A-Za-z0-9\-]+')
    ->name('legacy.html');

// Theme pages as clean paths
Route::get('{page}', [PageController::class, 'show'])
    ->where(
        'page',
        'about-us|contact-us|services|services-details|project|project-details|project-details-2|virtual-tour|team|team-details|index-3|index-3-light|index-4|index-5|index-light|404|services-2|blog-with-sidebar|blog-standard|blog-2-colum|blog-3-colum|blog-single|blog-single-with-sidebar'
    )
    ->name('page');
