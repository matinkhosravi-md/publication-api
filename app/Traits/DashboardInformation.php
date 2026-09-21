<?php

namespace App\Traits;


use App\Services\BookmarkService;
use App\Services\CheckoutService;
use App\Services\CommentService;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\ProductService;
use App\Services\PublisherService;
use App\Services\TicketingService;
use Illuminate\Http\Request;

trait DashboardInformation
{
    /**
     * @param Request $request
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function productInformation(Request $request)
    {
        $productService = app()->make(ProductService::class);
        return $productService->getDashboardInformation($request);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function commentInformation(Request $request)
    {
        $commentService = app()->make(CommentService::class);
        $comment=$commentService->getDashboardInformation($request);
        $comment["bookmark_section"]=$this->bookmarkInformation($request);
        return $comment;

    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function bookmarkInformation(Request $request)
    {
        $bookmarkService = app()->make(BookmarkService::class);
        return $bookmarkService->getDashboardInformation($request);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function ticketingInformation(Request $request)
    {
        $ticketingService = app()->make(TicketingService::class);
        return $ticketingService->getDashboardInformation($request);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function paymentInformation(Request $request)
    {
        $paymentService = app()->make(PaymentService::class);
        return $paymentService->getDashboardInformation($request);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function mostSaleInformation(Request $request)
    {
        $productService = app()->make(ProductService::class);
        return $productService->getMostSaleInformation($request);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function viewsInformation(Request $request)
    {
        $productService = app()->make(ProductService::class);
        return $productService->getViewsInformation($request);
    }

    public function accountantInformation(Request $request)
    {
        $paymentService = app()->make(PaymentService::class);
        return $paymentService->getPublisherDashboardInformation($request);
    }

    public function getShared($publisherId)
    {
        $publisherService = app()->make(PublisherService::class);
        return $publisherService->showById($publisherId);
    }

    public function checkoutInformation(Request $request)
    {
        $checkoutService = app()->make(CheckoutService::class);
        return $checkoutService->sumPrice($request->user()->id);
    }
}