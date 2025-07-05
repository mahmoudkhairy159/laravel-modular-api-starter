<?php

namespace Modules\FAQs\App\Http\Controllers\Admin;

use Exception;
use App\Traits\ApiResponseTrait;
use App\Http\Controllers\Controller;
use App\Types\CacheKeysType;
use Illuminate\Support\Facades\Auth;
use Modules\FAQs\App\Http\Requests\Admin\FaqTopic\StoreFaqTopicRequest;
use Modules\FAQs\App\Http\Requests\Admin\FaqTopic\UpdateFaqTopicRequest;
use Modules\FAQs\App\Repositories\FaqTopicRepository;
use Modules\FAQs\App\Transformers\Admin\FaqTopic\FaqTopicCollection;
use Modules\FAQs\App\Transformers\Admin\FaqTopic\FaqTopicResource;

class FaqTopicController extends Controller
{
    use ApiResponseTrait;
    protected $topicRepository;
    protected $_config;
    protected $guard;
    public function __construct(FaqTopicRepository $topicRepository)
    {
        $this->guard = 'admin-api';

        Auth::setDefaultDriver($this->guard);
        $this->_config = request('_config');
        $this->topicRepository = $topicRepository;
        // permissions
        $this->middleware('auth:' . $this->guard);
        $this->middleware(['permission:faqTopics.show'])->only(['index', 'show']);
        $this->middleware(['permission:faqTopics.create'])->only(['store']);
        $this->middleware(['permission:faqTopics.update'])->only(['update']);
        $this->middleware(['permission:faqTopics.destroy'])->only(['destroy', 'forceDelete', 'restore', 'getOnlyTrashed']);
    }
    /**Introduction
    Issues
    Changelog
    FAQ

     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $data = $this->topicRepository->getAll()->paginate();
            return $this->successResponse(new FaqTopicCollection($data));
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
    public function store(StoreFaqTopicRequest $request)
    {
        try {
            $data =  $request->validated();
            $data['created_by'] = auth()->guard($this->guard)->id();
            $created = $this->topicRepository->create($data);

            if ($created) {
                $this->clearFaqTopicsCache();
                return $this->messageResponse(
                    __("faqs::app.faqTopics.created-successfully"),
                    true,
                    201
                );
            } {
                return $this->messageResponse(
                    __("faqs::app.faqTopics.created-failed"),
                    false,
                    400
                );
            }
        } catch (Exception $e) {
            dd($e->getMessage());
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
            $data = $this->topicRepository->findOrFail($id);
            return $this->successResponse(new FaqTopicResource($data));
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
    public function update(UpdateFaqTopicRequest $request, $id)
    {
        try {
            $topic = $this->topicRepository->findOrFail($id);
            $data =  $request->validated();
            $data['updated_by'] = auth()->guard($this->guard)->id();
            $updated = $this->topicRepository->update($data, $id);

            if ($updated) {
                $this->clearFaqTopicsCache();
                return $this->messageResponse(
                    __("faqs::app.faqTopics.updated-successfully"),
                    true,
                    200
                );
            } {
                return $this->messageResponse(
                    __("faqs::app.faqTopics.updated-failed"),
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
            $deleted = $this->topicRepository->delete($id);
            if ($deleted) {
                $this->clearFaqTopicsCache();
                return $this->messageResponse(
                    __("faqs::app.faqTopics.deleted-successfully"),
                    true,
                    200
                );
            } {
                return $this->messageResponse(
                    __("faqs::app.faqTopics.deleted-failed"),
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
            $data = $this->topicRepository->getOnlyTrashed()->paginate();
            return $this->successResponse(new FaqTopicCollection($data));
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
            $deleted = $this->topicRepository->forceDelete($id);
            if ($deleted) {
                return $this->messageResponse(
                    __("faqs::app.faqTopics.deleted-successfully"),
                    true,
                    200
                );
            } {
                return $this->messageResponse(
                    __("faqs::app.faqTopics.deleted-failed"),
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
            $restored = $this->topicRepository->restore($id);
            if ($restored) {
                $this->clearFaqTopicsCache();
                return $this->messageResponse(
                    __("faqs::app.faqTopics.restored-successfully"),
                    true,
                    200
                );
            } {
                return $this->messageResponse(
                    __("faqs::app.faqTopics.restored-failed"),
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
    private function clearFaqTopicsCache()
    {
        $faqTopicsCacheKeys = CacheKeysType::getFaqTopicsCacheKeys();
        foreach ($faqTopicsCacheKeys as $faqTopicsCacheKey) {
            $this->deleteCache($faqTopicsCacheKey);
        }
    }
}
