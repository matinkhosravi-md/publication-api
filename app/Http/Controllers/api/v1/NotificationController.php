<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\pushNotification;
use App\Services\DeviceService;
use App\Services\NotificationService;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Kutia\Larafirebase\Facades\Larafirebase;
use function PHPSTORM_META\type;

class NotificationController extends Controller
{
    use Notifiable;
    protected $notificationService;
    protected $deviceService;

    public function __construct(NotificationService $notificationService, DeviceService $deviceService)
    {
        $this->notificationService = $notificationService;
        $this->deviceService = $deviceService;
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function callNotification(Request $request)
    {
        $input['user_id'] = $request->user()->id;
        $input['fcm_token'] = "frHZnXwUSpmrsQVKY5BN_K:APA91bHOfzxoKAQ57vJf0Xw-CCy7JwqjdLhGmfnuRIM_RquTHsOCdo7oQumP30CvUJ9hW5JKVDKQFBfOCK44TGBSfCnmYgiL0EPtOzPyqzbPJXWJW95X4ZXqvv9ocL8Zvs_B6rBbIhEx,cBd6sPg0Tgas4dHVKpoZ89:APA91bGaWjhZ-Om1K4GuaGjvWQiM0BQ7FnILPcr9icssFeKfdGxU5XxuHfsddXekSc96aIrCNJerqh3MmFoUNAu6zr8-U4-4KOUyv956ps7eLyTEi7on7-kXsQS8w978iM1Ho4wSkiRH";
        $input['title'] = 'this is a title';
        $input['message'] = 'this is a message';
        $input['destination'] = 'product';
        $input['args'] = 4261;
        $input['image'] = 'https://picsum.photos/200/300';
        $input['priority'] = 'high';

        return Larafirebase::withTitle($input["title"])
            ->withBody($input['message'])
            ->withImage($input['image'])
            ->withDestination($input['destination'])
            ->withArgs($input['args'])
            ->withPriority($input['priority'])
            ->sendMessage($input['fcm_token']);
//        return $this->notify(new pushNotification($input));
//       return $status = $this->notificationService->sendNotification($input);
//        if ($status) {
//            $addToTable = $this->notificationService->create($input);
//            if ($addToTable) {
//                return response('notification added successfully');
//            } else {
//                return response('notification add failed');
//            }
//        } else {
//            return response('sending notification failed');
//        }
    }
}
