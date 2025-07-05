<?php

namespace Modules\ContactMessage\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use Exception;
use Illuminate\Support\Facades\Auth;
use Modules\ContactMessage\App\Repositories\ContactMessageRepository;
use Modules\ContactMessage\App\Transformers\Admin\ContactMessage\ContactMessageCollection;
use Modules\ContactMessage\App\Transformers\Admin\ContactMessage\ContactMessageResource;

class ContactMessageController extends Controller
{
    use ApiResponseTrait;
    protected $contactMessageRepository;
    protected $_config;
    protected $guard;
    public function __construct(ContactMessageRepository $contactMessageRepository)
    {
        $this->guard = 'admin-api';

        Auth::setDefaultDriver($this->guard);
        $this->_config = request('_config');
        $this->contactMessageRepository = $contactMessageRepository;
        // permissions
        $this->middleware('auth:' . $this->guard);
        $this->middleware(['permission:contactMessages.show'])->only(['index', 'show']);
        $this->middleware(['permission:contactMessages.destroy'])->only(['destroy']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $data = $this->contactMessageRepository->getAll()->paginate();
            return $this->successResponse(new ContactMessageCollection($data));
        } catch (Exception $e) {
            return $this->errorResponse(
                [],
                __('app.something-went-wrong'),
                500
            );
        }
    }

    public function show(string $id)
    {
        try {
            $data = $this->contactMessageRepository->getOneById($id);
            if (!$data) {
                return $this->messageResponse(
                    __('app.data-not-found'),
                    false,
                    400
                );
            }
            return $this->successResponse(new ContactMessageResource($data));
        } catch (Exception $e) {
            return $this->errorResponse(
                [],
                __('app.something-went-wrong'),
                500
            );
        }
    }

    public function destroy(string $id)
    {
        try {
            $deleted = $this->contactMessageRepository->delete($id);
            if ($deleted) {
                return $this->messageResponse(
                    __("contactmessage::app.contactMessages.deleted-successfully"),
                    true,
                    200
                );
            } {
                return $this->messageResponse(
                    __("contactmessage::app.contactMessages.deleted-failed"),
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
