<?php

namespace Modules\FAQs\App\Http\Controllers\Admin;
use Exception;
use App\Traits\ApiResponseTrait;
use App\Http\Controllers\Controller;
use App\Types\CacheKeysType;
use Illuminate\Support\Facades\Auth;
use Modules\FAQs\App\Http\Requests\Admin\Faq\StoreFaqRequest;
use Modules\FAQs\App\Http\Requests\Admin\Faq\UpdateFaqRequest;
use Modules\FAQs\App\Repositories\FaqRepository;
use Modules\FAQs\App\Transformers\Admin\Faq\FaqCollection;
use Modules\FAQs\App\Transformers\Admin\Faq\FaqResource;

class FaqController extends Controller
{
    use ApiResponseTrait;


    protected $faqRepository;

    protected $_config;
    protected $guard;

    public function __construct(FaqRepository $faqRepository)
    {
        $this->guard = 'admin-api';

        Auth::setDefaultDriver($this->guard);
        $this->_config = request('_config');
        $this->faqRepository = $faqRepository;
        // permissions
        $this->middleware('auth:' . $this->guard);
        $this->middleware(['permission:faqs.show'])->only(['index', 'show', 'getByTopicId']);
        $this->middleware(['permission:faqs.create'])->only(['store']);
        $this->middleware(['permission:faqs.update'])->only(['update']);
        $this->middleware(['permission:faqs.destroy'])->only(['destroy', 'forceDelete', 'restore', 'getOnlyTrashed']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $data = $this->faqRepository->getAll()->paginate();
            if (!$data) {
                return $this->messageResponse(
                    __("app.data_not_found'"),
                    false,
                    404
                );
            }
            return $this->successResponse(new FaqCollection($data));
        } catch (Exception $e) {
            return $this->errorResponse(
                [$e->getMessage(), $e->getCode()],
                __('app.something-went-wrong'),
                500
            );
        }
    }


    public function getByTopicId($topic_id)
    {
        try {
            $data = $this->faqRepository->getFaqsByTopicId($topic_id)->get();
            return $this->successResponse(FaqResource::collection($data));
        } catch (Exception $e) {
            return $this->errorResponse(
                [],
                __('app.something-went-wrong'),
                500
            );
        }
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFaqRequest $request)
    {
        try {
            $data =  $request->validated();
            $data['created_by'] = auth()->guard($this->guard)->id();
            $created = $this->faqRepository->create($data);

            if ($created) {
                $this->clearFaqsCache();
                $this->clearFaqsByTopicIdCache($created->topic_id);
                return $this->messageResponse(
                    __("faqs::app.faqs.created-successfully"),
                    true,
                    201
                );
            } {
                return $this->messageResponse(
                    __("faqs::app.faqs.created-failed"),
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

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        try {
            $data = $this->faqRepository->findOrFail($id);
            return $this->successResponse(new FaqResource($data));
        } catch (Exception $e) {
            return $this->errorResponse(
                [],
                __('app.something-went-wrong'),
                500
            );
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFaqRequest $request, $id)
    {
        try {
            $faq = $this->faqRepository->findOrFail($id);
            $data =  $request->validated();
            $data['updated_by'] = auth()->guard($this->guard)->id();
            $updated = $this->faqRepository->update($data, $id);

            if ($updated) {
                $this->clearFaqsCache();
                $this->clearFaqsByTopicIdCache($faq->topic_id);
                return $this->messageResponse(
                    __("faqs::app.faqs.updated-successfully"),
                    true,
                    200
                );
            } {
                return $this->messageResponse(
                    __("faqs::app.faqs.updated-failed"),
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $faq=$this->faqRepository->findOrFail($id);
            $deleted = $this->faqRepository->delete($id);
            if ($deleted) {
                $this->clearFaqsCache();
                $this->clearFaqsByTopicIdCache($faq->topic_id);
                return $this->messageResponse(
                    __("faqs::app.faqs.deleted-successfully"),
                    true,
                    200
                );
            } {
                return $this->messageResponse(
                    __("faqs::app.faqs.deleted-failed"),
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

    /***********Trashed model SoftDeletes**************/
    public function getOnlyTrashed()
    {
        try {
            $data = $this->faqRepository->getOnlyTrashed()->paginate();
            return $this->successResponse(new FaqCollection($data));
        } catch (Exception $e) {
            return $this->errorResponse(
                [],
                __('app.something-went-wrong'),
                500
            );
        }
    }

    public function forceDelete($id)
    {
        try {
            $deleted = $this->faqRepository->forceDelete($id);
            if ($deleted) {
                return $this->messageResponse(
                    __("faqs::app.faqs.deleted-successfully"),
                    true,
                    200
                );
            } {
                return $this->messageResponse(
                    __("faqs::app.faqs.deleted-failed"),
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

    public function restore($id)
    {
        try {
            $restored = $this->faqRepository->restore($id);
            if ($restored) {
                $this->clearFaqsCache();
                $this->clearFaqsByTopicIdCache($restored->topic_id);
                return $this->messageResponse(
                    __("faqs::app.faqs.restored-successfully"),
                    true,
                    200
                );
            } {
                return $this->messageResponse(
                    __("faqs::app.faqs.restored-failed"),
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
    /***********Trashed model SoftDeletes**************/
    private function clearFaqsCache()
    {
        $this->deleteCache(CacheKeysType::FAQS_CACHE);
    }
    private function clearFaqsByTopicIdCache($topic_id)
    {
        $this->deleteCache(CacheKeysType::faqsCacheKey($topic_id));
    }
}
