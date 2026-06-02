<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// ============================================
// 301 REDIRECTS - OLD URLs TO NEW SEO-FRIENDLY URLs
// ============================================

// Industry redirects
Route::redirect('/education', '/education-digital-marketing-agency-dubai', 301);
Route::redirect('/ecommerce', '/ecommerce-digital-marketing-agency-dubai', 301);
Route::redirect('/automotive', '/automotive-digital-marketing-agency-dubai', 301);
Route::redirect('/realestate', '/real-estate-digital-marketing-agency-dubai', 301);
Route::redirect('/healthcare', '/healthcare-digital-marketing-agency-dubai', 301);
Route::redirect('/industries', '/digital-marketing-industries-dubai', 301);
Route::redirect('/manufacturing', '/manufacturing-digital-marketing-agency-dubai', 301);
Route::redirect('/b2b-marketing', '/b2b-digital-marketing-agency-dubai', 301);
Route::redirect('/retail-brands', '/retail-digital-marketing-agency-dubai', 301);

// SEO specific redirects
Route::redirect('/franchise-seo', '/franchise-seo-agency-dubai', 301);
Route::redirect('/ecommerce-seo', '/ecommerce-seo-agency-dubai', 301);
Route::redirect('/link-building', '/link-building-services-dubai', 301);
Route::redirect('/seo-strategies', '/seo-strategy-services-dubai', 301);
Route::redirect('/best-seo-tools-2018', '/blog', 301); // Redirect to blog until new blog post is created
Route::redirect('/11-best-seo-tools-you-must-try-in-2021', '/blog', 301); // Redirect to blog until new blog post is created

// Marketing redirects
Route::redirect('/request-strategy', '/digital-marketing-strategy-consultation-dubai', 301);
Route::redirect('/tiktok-marketing', '/tiktok-marketing-agency-dubai', 301);
Route::redirect('/youtube-marketing', '/youtube-marketing-agency-dubai', 301);
Route::redirect('/twitter-marketing', '/twitter-marketing-agency-dubai', 301);
Route::redirect('/snapchat-marketing', '/snapchat-marketing-agency-dubai', 301);
Route::redirect('/linkedin-marketing', '/linkedin-marketing-agency-dubai', 301);
Route::redirect('/instagram-marketing', '/instagram-marketing-agency-dubai', 301);

// Additional marketing redirects from 404 list
Route::redirect('/how-can-mobile-marketing-improve-a-business', '/blog', 301); // Redirect to blog until content is created
Route::redirect('/best-time-to-post-on-', '/best-time-to-post-on-instagram-in-uae', 301);
Route::redirect('/video-marketing-agency-dubai', '/youtube-marketing-agency-dubai', 301);

// Page redirects
Route::redirect('/service', '/', 301);
Route::redirect('/marketing-and-branding', '/our-portfolio', 301);
Route::redirect('/websites', '/our-portfolio', 301);
Route::redirect('/digital-marketing-agency-in-dubai', '/', 301);
Route::redirect('/seo-ranks', '/seo-company-dubai', 301);

// Mobile app redirects
Route::redirect('/mobile-app-development', '/mobile-app-development-in-dubai', 301);
Route::redirect('/mobile-application-development', '/mobile-app-development-in-dubai', 301);

// Social media redirects
Route::redirect('/social-media-marketing', '/social-media-marketing-in-dubai', 301);
Route::redirect('/facebook-marketing-agency-dubai', '/facebook-marketing-agency-in-dubai', 301);

// Web and video redirects
Route::redirect('/web-design-company-abu-dhabi', '/website-design-company-in-dubai', 301);
Route::redirect('/video-production-agency', '/youtube-marketing-agency-dubai', 301);

// Blog redirects
Route::redirect('/replacement-for-googles-structured-data-testing-tool-schema-markup-validator-complete-guide', '/replacement-for-googles-structured-data-testing-tool-launches', 301);

// Existing redirects (kept)
Route::redirect('/web-development-agency-dubai', '/website-design-company-in-dubai', 301);
Route::redirect('/search-engine-optimization', '/seo-company-dubai', 301);
Route::redirect('/top-5-web-design-trends-in-2021', '/top-5-web-design-trends-in-dubai', 301);
Route::redirect('/sms-marketing-agency-dubai', '/sms-marketing-in-dubai', 301);
Route::redirect('/mobile-app-development-company', '/mobile-app-development-in-dubai', 301);
Route::redirect('/search-engine-marketing-agency', '/search-engine-marketing-dubai', 301);
Route::redirect('/privacy_policy', '/privacy-policy', 301);
Route::redirect('/the-anatomy-of-a-great-why-do-you-need-to-add-a-support-bot-to-your-website', '/why-do-you-need-to-add-a-support-bot-to-your-website', 301);
Route::redirect('/what-the-best-the-most-cutting-edge-web-development-technologies-pros-do', '/web-development-technologies-pros', 301);
Route::redirect('/linkedin-marketing-agency-dubai', '/linkedin-marketing-agency-dubai', 301);

// ============================================
// ORIGINAL ROUTES (KEPT EXACTLY AS IN YOUR OLD FILE)
// ============================================

// Route::get('/', function () {
//     return view('index');
// });
Route::get('seotes', function () {
    return view('seotest');
});
Route::get('/seotest', function () {
    return view('seotest');
});
// Route::get('indexx', function () {
//     return view('indexx');
// });

Route::get('cache_clear', function () {
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');
    Artisan::call('config:clear');
    return ('Cache Clear Now');
});

Route::get('/', [App\Http\Controllers\Controller::class, 'index'])->name('blog.index');
Route::get('/about-us', [App\Http\Controllers\Controller::class, 'aboutus']);
Route::get('/website-design-company-in-dubai', [App\Http\Controllers\Controller::class, 'websitedesigncompany']);
Route::get('/automotive-digital-marketing-agency-dubai', [App\Http\Controllers\Controller::class, 'automotive']);
Route::get('/b2b-digital-marketing-agency-dubai', [App\Http\Controllers\Controller::class, 'b2bmarketing']);
Route::get('/career', [App\Http\Controllers\Controller::class, 'career']);
Route::get('/contacts', [App\Http\Controllers\Controller::class, 'contacts']);
Route::get('/custom-web-development-company-dubai', [App\Http\Controllers\Controller::class, 'customweb']);
Route::get('/social-media-marketing-in-dubai', [App\Http\Controllers\Controller::class, 'socialmedia']);
Route::get('/display-advertising-company', [App\Http\Controllers\Controller::class, 'displayadvertisingcompany']);
Route::get('/ecommerce-website-development-dubai', [App\Http\Controllers\Controller::class, 'ecommercewebsitedevelopment']);
Route::get('/ecommerce-seo-agency-dubai', [App\Http\Controllers\Controller::class, 'ecommerceseo']);
Route::get('/ecommerce-digital-marketing-agency-dubai', [App\Http\Controllers\Controller::class, 'ecommerce']);
Route::get('/education-digital-marketing-agency-dubai', [App\Http\Controllers\Controller::class, 'education']);
Route::get('/email-marketing-agency', [App\Http\Controllers\Controller::class, 'emailmarketing']);
Route::get('/facebook-marketing-agency-in-dubai', [App\Http\Controllers\Controller::class, 'facebookmarketing']);
Route::get('/franchise-seo-agency-dubai', [App\Http\Controllers\Controller::class, 'franchiseseo']);
Route::get('/healthcare-digital-marketing-agency-dubai', [App\Http\Controllers\Controller::class, 'healthcare']);
Route::get('/digital-marketing-industries-dubai', [App\Http\Controllers\Controller::class, 'industries'])->name('industries');
Route::get('/influncer-marketing-agency-dubai', [App\Http\Controllers\Controller::class, 'influncermarketing']);
Route::get('/instagram-marketing-agency-dubai', [App\Http\Controllers\Controller::class, 'instagrammarketing']);
Route::get('/link-building-services-dubai', [App\Http\Controllers\Controller::class, 'linkbuilding']);
Route::get('/linkedin-marketing-agency-dubai', [App\Http\Controllers\Controller::class, 'linkedinmarketing']);
Route::get('/local-seo-in-dubai', [App\Http\Controllers\Controller::class, 'localseo']);
Route::get('/logo-design-company-dubai', [App\Http\Controllers\Controller::class, 'logodesign']);
Route::get('/manufacturing-digital-marketing-agency-dubai', [App\Http\Controllers\Controller::class, 'manufacturings']);
Route::get('/mobile-app-development-in-dubai', [App\Http\Controllers\Controller::class, 'mobileappdevelopment']);
Route::get('/pay-per-click-advertising', [App\Http\Controllers\Controller::class, 'payperclick']);
Route::get('/php-web-development-company-in-dubai', [App\Http\Controllers\Controller::class, 'phpwebdevelopment']);
Route::get('/seo-packages-dubai', [App\Http\Controllers\Controller::class, 'seopackagesdubai']);
Route::get('/our-portfolio', [App\Http\Controllers\Controller::class, 'ourportfolio']);
Route::get('/privacy-policy', [App\Http\Controllers\Controller::class, 'privacypolicy']);
Route::get('/real-estate-digital-marketing-agency-dubai', [App\Http\Controllers\Controller::class, 'realestate']);
Route::get('/remarketing-and-retargeting-ads', [App\Http\Controllers\Controller::class, 'remarketingretargetingads']);
Route::get('/retail-digital-marketing-agency-dubai', [App\Http\Controllers\Controller::class, 'retailbrands']);
Route::get('/search-advertising-company', [App\Http\Controllers\Controller::class, 'searchadvertisingcompany']);
Route::get('/search-engine-marketing-dubai', [App\Http\Controllers\Controller::class, 'searchenginemarketing']);
Route::get('/seo-company-dubai', [App\Http\Controllers\Controller::class, 'seocompanydubai']);
Route::get('/shopify-web-design-company-in-dubai', [App\Http\Controllers\Controller::class, 'shopifywebdesign']);
Route::get('/sms-marketing-in-dubai', [App\Http\Controllers\Controller::class, 'smsmarketing']);
Route::get('/snapchat-marketing-agency-dubai', [App\Http\Controllers\Controller::class, 'snapchatmarketing']);
Route::get('/technical-seo', [App\Http\Controllers\Controller::class, 'technicalseo']);
Route::get('/tiktok-marketing-agency-dubai', [App\Http\Controllers\Controller::class, 'tiktokmarketing']);
Route::get('/tips-tricks', [App\Http\Controllers\Controller::class, 'tipstricks']);
Route::get('/twitter-marketing-agency-dubai', [App\Http\Controllers\Controller::class, 'twittermarketing']);
Route::get('/web-maintenance-company-dubai', [App\Http\Controllers\Controller::class, 'webmaintenancecompany']);
Route::get('/website-redesign-company-in-dubai', [App\Http\Controllers\Controller::class, 'websiteredesigncompany']);
Route::get('/wordpress-development-company-dubai', [App\Http\Controllers\Controller::class, 'wordpressdevelopment']);
Route::get('/youtube-marketing-agency-dubai', [App\Http\Controllers\Controller::class, 'youtubemarketing']);
Route::get('/digital-marketing-strategy-consultation-dubai', [App\Http\Controllers\Controller::class, 'requeststrategy']);
Route::get('/lead-generation-company-in-dubai', [App\Http\Controllers\Controller::class, 'leadgenerationcompany']);
Route::get('/best-time-to-post-on-instagram-in-uae', [App\Http\Controllers\Controller::class, 'bestTimeToPost']); // Add this if controller method exists
Route::get('/replacement-for-googles-structured-data-testing-tool-launches', [App\Http\Controllers\Controller::class, 'structuredDataReplacement']); // Add this if controller method exists

// Route::get('/about-us', function () {
//     return view('about');
// });
// Route::get('/website-design-company-in-dubai', function () {
//     return view('web-development');
// });
Route::get('/blog/category/{category}', [App\Http\Controllers\Controller::class, 'blogcateg']);

Route::get('/web-design-company-sharjah', function () {
    return view('wsharja');
});
Route::get('/digital-marketing-agency-in-sharjah', function () {
    return view('sharjah');
});
Route::get('/digital-marketing-agency-in-abu-dhabi', function () {
    return view('abu');
});

Route::get('thankyou', function () {
    return view('thankyou');
});

Route::get('/404', function () {
    return view('errors.404');
});

Route::post('/contaform', [App\Http\Controllers\Controller::class, 'bookform']);
Route::post('/planform', [App\Http\Controllers\Controller::class, 'planform']);
Route::get('/blog', [App\Http\Controllers\Controller::class, 'blog'])->name('blog');

Route::get('login', function () {
    return view('auth.login');
});
Route::post('/jobfom', [App\Http\Controllers\Controller::class, 'jobfom']);

Route::get('/typeahead_autocomplete/action', [App\Http\Controllers\Controller::class, 'action'])->name('typeahead_autocomplete.action');
Route::post('search/{catename}', [App\Http\Controllers\Controller::class, 'secategorypage']);

Auth::routes(['register' => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/bloglist', [App\Http\Controllers\Controller::class, 'bloglist'])->name('bloglist');
Route::get('/blogadd', [App\Http\Controllers\Controller::class, 'blognew'])->name('blogadd');
Route::post('/blogadddb', [App\Http\Controllers\Controller::class, 'blogadddb'])->name('blogadddb');
Route::get('/blog-info/{id}', [App\Http\Controllers\Controller::class, 'blog_info'])->name('blog-info');
Route::post('/blogaddupdb', [App\Http\Controllers\Controller::class, 'blogaddupdb'])->name('blogaddupdb');
Route::get('/delete_blog/{id}', [App\Http\Controllers\Controller::class, 'delete_blog'])->name('delete_blog');

// blog img
Route::get('/blogimgadd', [App\Http\Controllers\Controller::class, 'blogimgadd']);
Route::post('/blogimgadddb', [App\Http\Controllers\Controller::class, 'blogimgadddb']);
Route::get('/delete_blogimg/{id}', [App\Http\Controllers\Controller::class, 'delete_blogimg']);

Route::get('/newmetlist', [App\Http\Controllers\Controller::class, 'newmetlist'])->name('newmetlist');
Route::post('/newmetlistadddb', [App\Http\Controllers\Controller::class, 'newmetlistadddb'])->name('newmetlistadddb');
Route::post('/newmetlistupdb', [App\Http\Controllers\Controller::class, 'newmetlistupdb'])->name('newmetlistupdb');

Route::get('/newmetlist_info/{id}', [App\Http\Controllers\Controller::class, 'newmetlist_info'])->name('newmetlist_info');

Route::get('/metlist', [App\Http\Controllers\Controller::class, 'metlist'])->name('metlist');

Route::get('/headerandfooter', [App\Http\Controllers\Controller::class, 'hedrfotr'])->name('hedrfotr');
Route::post('/headerupddb', [App\Http\Controllers\Controller::class, 'headerupddb'])->name('headerupddb');
Route::get('/delete_metpage/{id}', [App\Http\Controllers\Controller::class, 'delete_metpage'])->name('delete_metpage');

Route::get('/passwordchange', [App\Http\Controllers\Controller::class, 'passwordchange'])->name('passwordchange');
Route::post('/passchang', [App\Http\Controllers\Controller::class, 'passchang'])->name('passchang');

Route::get('{slug}', [App\Http\Controllers\Controller::class, 'sblogdetails']);
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
