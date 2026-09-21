<?php

namespace App\Notifications;

use App\Traits\MustVerifyContact;
use App\Traits\VerifyByOtp;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Kavenegar\LaravelNotification\KavenegarChannel;
use \Kavenegar\KavenegarApi;
class verifyPhone extends Notification
{
    use Queueable , VerifyByOtp , MustVerifyContact;


    protected $content;
    protected $sender;
    public $user;
    public $noOtp;
    public $template;

    public function __construct($user,$template)
    {
        $this->content = 'نشر';
        $this->sender = "100044400";
        $this->user=$user;
        $this->template=$template;
    }


    /**
     * Get the notification's channels.
     *
     * @param mixed $notifiable
     *
     * @return array|string
     */

    /**
     * Build the mail representation of the notification.
     *
     * @param mixed $notifiable
     *
     * @return array|string
     */
    public function via($notifiable)
    {
        return [KavenegarChannel::class];
    }

    /**
     * @param $notifiable
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function toSMS($notifiable)
    {

        $otp = $this->deleteAndGenerateOtp($this->user);
        $smsApi = new KavenegarApi(config('kavenegar.key'));
        $result=$smsApi->VerifyLookup($this->user->phone,$otp,'','',$this->template);
        return $result;
    }
}
