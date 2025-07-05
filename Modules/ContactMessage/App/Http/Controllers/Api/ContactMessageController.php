<?php

namespace Modules\ContactMessage\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use Exception;
use Illuminate\Support\Facades\Auth;
use Modules\ContactMessage\App\Http\Requests\Api\ContactMessage\StoreContactMessageRequest;
use Modules\ContactMessage\App\Repositories\ContactMessageRepository;

class ContactMessageController extends Controller
{
    use ApiResponseTrait;


    protected $contactMessageRepository;

    protected $_config;
    protected $guard;

    public function __construct(ContactMessageRepository $contactMessageRepository)
    {
        $this->guard = 'user-api';

        Auth::setDefaultDriver($this->guard);
        $this->_config = request('_config');
        $this->contactMessageRepository = $contactMessageRepository;
        // permissions
        // $this->middleware('auth:' . $this->guard);
    }

    public function store(StoreContactMessageRequest $request)
    {
        try {
            $data =  $request->validated();
            $data['ip']= $request->ip();
            $created = $this->contactMessageRepository->create($data);

            if ($created) {
                return $this->messageResponse(
                    __("contactmessage::app.contactMessages.created-successfully"),
                    true,
                    201
                );
            } {
                return $this->messageResponse(
                    __("contactmessage::app.contactMessages.created-failed"),
                    false,
                    400
                );
            }
        } catch (Exception $e) {
            return $this->errorResponse(
                [],
                __('app.something-went-wrong'),
                500
            );
        }
    }
}
