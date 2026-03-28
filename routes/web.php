<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\AboutController;
use App\Http\Controllers\Front\BlogController;
use App\Http\Controllers\Front\PhotoController;
use App\Http\Controllers\Front\VideoController;
use App\Http\Controllers\Front\FaqController;
use App\Http\Controllers\Front\TermsController;
use App\Http\Controllers\Front\PrivacyController;
use App\Http\Controllers\Front\ContactController;
use App\Http\Controllers\Front\SubscriberController;
use App\Http\Controllers\Front\RoomController;
use App\Http\Controllers\Front\BookingController;
use App\Http\Controllers\ChatController;

/* Front */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/post/{id}', [BlogController::class, 'single_post'])->name('post');
Route::get('/photo-gallery', [PhotoController::class, 'index'])->name('photo_gallery');
Route::get('/video-gallery', [VideoController::class, 'index'])->name('video_gallery');
Route::get('/faq', [FaqController::class, 'index'])->name('faq');
Route::get('/terms-and-conditions', [TermsController::class, 'index'])->name('terms');
Route::get('/privacy-policy', [PrivacyController::class, 'index'])->name('privacy');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact/send-email', [ContactController::class, 'send_email'])->name('contact_send_email');
Route::post('/subscriber/send-email', [SubscriberController::class, 'send_email'])->name('subscriber_send_email');
Route::get('/subscriber/verify/{email}/{token}', [SubscriberController::class, 'verify'])->name('subscriber_verify');
Route::get('/room', [RoomController::class, 'index'])->name('room');
Route::get('/room/{id}', [RoomController::class, 'single_room'])->name('room_detail');

/* AI Chat Support */
Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
Route::post('/chat/query', [ChatController::class, 'handleQuery'])->name('chat.query');
Route::post('/chat/recommendations', [ChatController::class, 'getRecommendations'])->name('chat.recommendations');
Route::post('/chat/policy', [ChatController::class, 'answerPolicy'])->name('chat.policy');
Route::post('/chat/travel-tips', [ChatController::class, 'getTravelTips'])->name('chat.travel_tips');
Route::post('/chat/booking-assist', [ChatController::class, 'assistBooking'])->name('chat.booking_assist');
Route::post('/chat/send', [ChatController::class, 'chat'])->name('chat.send');
Route::get('/chat/history', [ChatController::class, 'getChatHistory'])->name('chat.history');
Route::delete('/chat/history', [ChatController::class, 'clearChatHistory'])->name('chat.clear_history');

/* Enhanced Room Features */
Route::post('/room/check-availability', [RoomController::class, 'checkAvailability'])->name('room.check_availability');
Route::post('/room/recommendations', [RoomController::class, 'getRecommendations'])->name('room.recommendations');
Route::post('/room/search', [RoomController::class, 'search'])->name('room.search');


Route::post('/booking/submit', [BookingController::class, 'cart_submit'])->name('cart_submit');
Route::get('/cart', [BookingController::class, 'cart_view'])->name('cart');
Route::get('/cart/delete/{id}', [BookingController::class, 'cart_delete'])->name('cart_delete');
Route::get('/cancel-booking', [BookingController::class, 'cancel_booking'])->name('cancel_booking');
Route::get('/checkout', [BookingController::class, 'checkout'])->name('checkout');
Route::post('/payment', [BookingController::class, 'payment'])->name('payment');

Route::get('/payment/paypal/{price}', [BookingController::class, 'paypal'])->name('paypal');
Route::post('/payment/stripe/{price}', [BookingController::class, 'stripe'])->name('stripe');
Route::post('/payment/cod/{price}', [BookingController::class, 'cod'])->name('cod');

