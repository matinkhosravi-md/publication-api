<?php

namespace App\Providers;

use App\Repositories\Account\AccountRepository;
use App\Repositories\Account\AccountRepositoryInterface;
use App\Repositories\Address\AddressRepository;
use App\Repositories\Address\AddressRepositoryInterface;
use App\Repositories\Admin\AdminRepository;
use App\Repositories\Admin\AdminRepositoryInterface;

use App\Repositories\Advertisement\AdvertisementRepository;
use App\Repositories\Advertisement\AdvertisementRepositoryInterface;
use App\Repositories\Annotation\AnnotationRepository;
use App\Repositories\Annotation\AnnotationRepositoryInterface;
use App\Repositories\Bank\BankRepository;
use App\Repositories\Bank\BankRepositoryInterface;
use App\Repositories\BaseRepository;
use App\Repositories\Basket\BasketRepository;
use App\Repositories\Basket\BasketRepositoryInterface;
use App\Repositories\Book\BookRepository;
use App\Repositories\Book\BookRepositoryInterface;
use App\Repositories\Bookmark\BookmarkRepository;
use App\Repositories\Bookmark\BookmarkRepositoryInterface;
use App\Repositories\Category\CategoryRepository;
use App\Repositories\Category\CategoryRepositoryInterface;
use App\Repositories\Checkout\CheckoutRepository;
use App\Repositories\Checkout\CheckoutRepositoryInterface;
use App\Repositories\Comment\CommentRepository;
use App\Repositories\Comment\CommentRepositoryInterface;
use App\Repositories\CountryCode\CountryCodeRepository;
use App\Repositories\CountryCode\CountryCodeRepositoryInterface;
use App\Repositories\Course\CourseRepository;
use App\Repositories\Course\CourseRepositoryInterface;
use App\Repositories\Coworker\CoworkerRepository;
use App\Repositories\Coworker\CoworkerRepositoryInterface;
use App\Repositories\Creator\CreatorRepository;
use App\Repositories\Creator\CreatorRepositoryInterface;
use App\Repositories\CreditCode\CreditCodeRepositoryInterface;
use App\Repositories\CreditCode\CreditCodeRepository;
use App\Repositories\Department\DepartmentRepository;
use App\Repositories\Department\DepartmentRepositoryInterface;
use App\Repositories\Device\DeviceRepository;
use App\Repositories\Device\DeviceRepositoryInterface;
use App\Repositories\EloquentRepositoryInterface;
use App\Repositories\Episode\EpisodeRepository;
use App\Repositories\Episode\EpisodeRepositoryInterface;
use App\Repositories\Field\FieldRepository;
use App\Repositories\Field\FieldRepositoryInterface;
use App\Repositories\File\FileRepository;
use App\Repositories\File\FileRepositoryInterface;
use App\Repositories\Image\ImageRepository;
use App\Repositories\Image\ImageRepositoryInterface;
use App\Repositories\Mobile\MobileRepository;
use App\Repositories\Mobile\MobileRepositoryInterface;
use App\Repositories\Navbar\NavbarRepository;
use App\Repositories\Navbar\NavbarRepositoryInterface;
use App\Repositories\Notification\NotificationRepository;
use App\Repositories\Notification\NotificationRepositoryInterface;
use App\Repositories\Order\OrderRepository;
use App\Repositories\Order\OrderRepositoryInterface;
use App\Repositories\Orientation\OrientationRepository;
use App\Repositories\Orientation\OrientationRepositoryInterface;
use App\Repositories\Otp\OtpRepository;
use App\Repositories\Otp\OtpRepositoryInterface;
use App\Repositories\Package\PackageRepository;
use App\Repositories\Package\PackageRepositoryInterface;
use App\Repositories\Payment\PaymentRepository;
use App\Repositories\Payment\PaymentRepositoryInterface;
use App\Repositories\Product\ProductRepository;
use App\Repositories\Product\ProductRepositoryInterface;
use App\Repositories\Publisher\PublisherRepository;
use App\Repositories\Publisher\PublisherRepositoryInterface;
use App\Repositories\Rate\RateRepository;
use App\Repositories\Rate\RateRepositoryInterface;
use App\Repositories\SalesRepresentative\SalesRepresentativeRepository;
use App\Repositories\SalesRepresentative\SalesRepresentativeRepositoryInterface;
use App\Repositories\Scratch\ScratchRepository;
use App\Repositories\Scratch\ScratchRepositoryInterface;
use App\Repositories\SearchHistory\SearchHistoryRepository;
use App\Repositories\SearchHistory\SearchHistoryRepositoryInterface;
use App\Repositories\Setting\SettingRepository;
use App\Repositories\Setting\SettingRepositoryInterface;
use App\Repositories\Sound\SoundRepository;
use App\Repositories\Sound\SoundRepositoryInterface;
use App\Repositories\Subscription\SubscriptionRepository;
use App\Repositories\Subscription\SubscriptionRepositoryInterface;
use App\Repositories\Tag\TagRepository;
use App\Repositories\Tag\TagRepositoryInterface;
use App\Repositories\Tax\TaxRepository;
use App\Repositories\Tax\TaxRepositoryInterface;
use App\Repositories\Ticketing\TicketingRepository;
use App\Repositories\Ticketing\TicketingRepositoryInterface;
use App\Repositories\Transfer\TransferRepository;
use App\Repositories\Transfer\TransferRepositoryInterface;
use App\Repositories\User\UserRepository;
use App\Repositories\User\UserRepositoryInterface;
use App\Repositories\UserProduct\UserProductRepository;
use App\Repositories\UserProduct\UserProductRepositoryInterface;
use App\Repositories\UserWatchLastPosition\UserWatchLastPositionRepository;
use App\Repositories\UserWatchLastPosition\UserWatchLastRepositoryInterface;
use App\Repositories\Video\VideoRepository;
use App\Repositories\Video\VideoRepositoryInterface;
use App\Repositories\Webinar\WebinarRepository;
use App\Repositories\Webinar\WebinarRepositoryInterface;
use App\Repositories\WebinarUser\WebinarUserRepository;
use App\Repositories\WebinarUser\WebinarUserRepositoryInterface;
use App\Repositories\Wordpress\WordpressRepository;
use App\Repositories\Wordpress\WordpressRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class RepositoriesServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(EloquentRepositoryInterface::class, BaseRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(OtpRepositoryInterface::class, OtpRepository::class);
        $this->app->bind(AdminRepositoryInterface::class, AdminRepository::class);
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(PublisherRepositoryInterface::class, PublisherRepository::class);
        $this->app->bind(TagRepositoryInterface::class, TagRepository::class);
        $this->app->bind(CreatorRepositoryInterface::class, CreatorRepository::class);
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
        $this->app->bind(CommentRepositoryInterface::class, CommentRepository::class);
        $this->app->bind(SettingRepositoryInterface::class, SettingRepository::class);
        $this->app->bind(AddressRepositoryInterface::class, AddressRepository::class);
        $this->app->bind(BasketRepositoryInterface::class, BasketRepository::class);
        $this->app->bind(BookmarkRepositoryInterface::class, BookmarkRepository::class);
        $this->app->bind(CourseRepositoryInterface::class, CourseRepository::class);
        $this->app->bind(DeviceRepositoryInterface::class, DeviceRepository::class);
        $this->app->bind(EpisodeRepositoryInterface::class, EpisodeRepository::class);
        $this->app->bind(FieldRepositoryInterface::class, FieldRepository::class);
        $this->app->bind(MobileRepositoryInterface::class, MobileRepository::class);
        $this->app->bind(OrderRepositoryInterface::class, OrderRepository::class);
        $this->app->bind(OrientationRepositoryInterface::class, OrientationRepository::class);
        $this->app->bind(PackageRepositoryInterface::class, PackageRepository::class);
        $this->app->bind(RateRepositoryInterface::class, RateRepository::class);
        $this->app->bind(SearchHistoryRepositoryInterface::class, SearchHistoryRepository::class);
        $this->app->bind(TaxRepositoryInterface::class, TaxRepository::class);
        $this->app->bind(TransferRepositoryInterface::class, TransferRepository::class);
        $this->app->bind(UserProductRepositoryInterface::class, UserProductRepository::class);
        $this->app->bind(CreditCodeRepositoryInterface::class, CreditCodeRepository::class);
        $this->app->bind(PaymentRepositoryInterface::class, PaymentRepository::class);
        $this->app->bind(SoundRepositoryInterface::class, SoundRepository::class);
        $this->app->bind(BookRepositoryInterface::class, BookRepository::class);
        $this->app->bind(VideoRepositoryInterface::class, VideoRepository::class);
        $this->app->bind(NotificationRepositoryInterface::class, NotificationRepository::class);
        $this->app->bind(CountryCodeRepositoryInterface::class, CountryCodeRepository::class);
        $this->app->bind(ImageRepositoryInterface::class, ImageRepository::class);
        $this->app->bind(AnnotationRepositoryInterface::class, AnnotationRepository::class);
        $this->app->bind(UserWatchLastRepositoryInterface::class, UserWatchLastPositionRepository::class);
        $this->app->bind(WordpressRepositoryInterface::class, WordpressRepository::class);
        $this->app->bind(AccountRepositoryInterface::class, AccountRepository::class);
        $this->app->bind(BankRepositoryInterface::class, BankRepository::class);
        $this->app->bind(CheckoutRepositoryInterface::class, CheckoutRepository::class);
        $this->app->bind(DepartmentRepositoryInterface::class, DepartmentRepository::class);
        $this->app->bind(TicketingRepositoryInterface::class, TicketingRepository::class);
        $this->app->bind(AdvertisementRepositoryInterface::class, AdvertisementRepository::class);
        $this->app->bind(CoworkerRepositoryInterface::class, CoworkerRepository::class);
        $this->app->bind(SalesRepresentativeRepositoryInterface::class, SalesRepresentativeRepository::class);
        $this->app->bind(NavbarRepositoryInterface::class, NavbarRepository::class);
        $this->app->bind(ScratchRepositoryInterface::class, ScratchRepository::class);
        $this->app->bind(SubscriptionRepositoryInterface::class, SubscriptionRepository::class);
        $this->app->bind(WebinarRepositoryInterface::class, WebinarRepository::class);
        $this->app->bind(WebinarUserRepositoryInterface::class, WebinarUserRepository::class);
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
