<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Sdg;
use App\Models\Media;
use App\Models\CaseStudy;
use App\Models\Portfolio;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CaseStudiesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search_article = $request->input('search_article');
        
        $data['articles'] = CaseStudy::when($search_article, function ($query, $search_article) {
            return $query->where('title', 'like', '%'.$search_article.'%');
        })->orderBy('id','desc')->paginate(10);

        return view()->first(['admin.caseStudies.caseStudies', 'admin.caseStudies.caseStudies'], $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['sdgData'] = Sdg::all();
        $case_studies_portfolio = CaseStudy::all()->pluck('portfolio_id')->filter();
        // $data['portfolios'] = Portfolio::whereNotIn('id', $case_studies_portfolio)->select('id', 'title')->get();
        $data['portfolios'] = Portfolio::select('id', 'title')->get();
        return view()->first(['admin.caseStudies.caseStudies-form', 'admin.caseStudies.caseStudies-form'], $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        DB::beginTransaction();
        try {
            $rules = [
                'case_study_title' => 'required|max:100',
                'card_content' => 'required|max:1000',
                'images' => 'required|array',
                'logo_images' => 'required|array',
                'description' => 'required',
                'content_images' => 'required|array',
                'website_url' => 'required|max:100',
                'portfolio' => 'required|exists:portfolio,id',
                'isInclusivity' => 'required|in: 0,1',
                'inclusivityContent' => 'required',
                'inclusivitySdg' => 'required|array',
                'isResilience' => 'required|in: 0,1',
                'resilienceContent' => 'required',
                'resilienceSdg' => 'required|array',
                'isClimate' => 'required|in: 0,1',
                'climateContent' => 'required',
                'climateChangeSdg' => 'required|array',            
            ];

            $messages = [
                'case_study_title.required' => 'Case Study title is required.',
                'case_study_title.max' => 'Case Study title must not exceed 100 characters.',
                'card_content.required' => 'Card content is required.',
                'card_content.max' => 'Card content must not exceed 1000 characters.',
                'images.required' => 'At least one image is required.',
                'images.array' => 'Images must be submitted as an array.',
                'logo_images.required' => 'Logo images are required.',
                'logo_images.array' => 'Logo images must be submitted as an array.',
                'description.required' => 'Description is required.',
                'content_images.required' => 'Content images are required.',
                'content_images.array' => 'Content images must be submitted as an array.',
                'website_url.required' => 'Website URL is required.',
                'website_url.max' => 'Website URL must not exceed 100 characters.',
                'portfolio.required' => 'Portfolio selection is required.',
                'portfolio.exists' => 'Selected portfolio does not exist.',
                'isInclusivity.required' => 'Inclusivity status is required.',
                'isInclusivity.in' => 'Inclusivity status must be either 0 or 1.',
                'inclusivityContent.required' => 'Inclusivity content is required.',
                'inclusivitySdg.required' => 'Inclusivity SDGs are required.',
                'inclusivitySdg.array' => 'Inclusivity SDGs must be submitted as an array.',
                'isResilience.required' => 'Resilience status is required.',
                'isResilience.in' => 'Resilience status must be either 0 or 1.',
                'resilienceContent.required' => 'Resilience content is required.',
                'resilienceSdg.required' => 'Resilience SDGs are required.',
                'resilienceSdg.array' => 'Resilience SDGs must be submitted as an array.',
                'isClimate.required' => 'Climate status is required.',
                'isClimate.in' => 'Climate status must be either 0 or 1.',
                'climateContent.required' => 'Climate content is required.',
                'climateChangeSdg.required' => 'Climate change SDGs are required.',
                'climateChangeSdg.array' => 'Climate change SDGs must be submitted as an array.',
            ];
            
            $validator = Validator::make($request->all(), $rules, $messages);

            if($validator->fails()) {
                return response()->json(['status'=>'failed','message'=>'Oops! Few of the details seems to be incomplete.','errors' => $validator->errors()]);
            }

            $image = '';
            $imagesize = 0;
            $logoimage = null;
            $logoimagesize = 0;
            $contentimage = null;
            $contentimagesize = 0;

            if(isset($request->images) && count($request->images) > 0) {
                foreach ($request->input('images', []) as $file) {
                    $media = Media::findOrFail($file);
                    $image = $media->name;
                    $imagesize = $media->size;
                }
            }

            if(isset($request->logo_images) && count($request->logo_images) > 0) {
                foreach ($request->input('logo_images', []) as $file) {
                    $media = Media::findOrFail($file);
                    $logoimage = $media->name;
                    $logoimagesize = $media->size;
                }
            }

            if(isset($request->content_images) && count($request->content_images) > 0) {
                foreach ($request->input('content_images', []) as $file) {
                    $media = Media::findOrFail($file);
                    $contentimage = $media->name;
                    $contentimagesize = $media->size;
                }
            }

            $inclusivitySdg = implode(',', $request->inclusivitySdg);
            $resilienceSdg = implode(',', $request->resilienceSdg);
            $climateChangeSdg = implode(',', $request->climateChangeSdg);
            
            $data = array(
                'card_content' => $request->card_content,
                'card_image' => $image,
                'card_image_size' => $imagesize,
                'title' => $request->case_study_title,
                'header_data' => $request->card_content,
                'image' => $logoimage,
                'image_size' => $logoimagesize,
                'case_study_image' => $contentimage,
                'case_study_image_size' => $contentimagesize,
                'content' => $request->description,
                'user_id' => auth()->user()->id,
                'is_inclusivity' => $request->isInclusivity,
                'inclusivity_sdg' => $inclusivitySdg,
                'inclusivity_content' => $request->inclusivityContent,
                'is_resilience' => $request->isResilience,
                'resilience_sdg' => $resilienceSdg,
                'resilience_content' => $request->resilienceContent,
                'is_climate_change' => $request->isClimate,
                'climate_sdg' => $climateChangeSdg,
                'climage_change_content' => $request->climateContent,
                'status' => 1,
                'website_link' => $request->website_url,
                'has_portfolio' => 1,
                'portfolio_id' => $request->portfolio,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            );

            $article_id = CaseStudy::create($data)->id;

            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'News '.$request->title.' added successfully','redirect'=>route('caseStudies.edit', ['caseStudy' => $article_id])]);
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            // $message = $this->modelNotFoundException($exception->getModel());
            $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Exception $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Throwable $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['article'] = CaseStudy::findOrFail($id);
        $data['sdgData'] = Sdg::all();
        $case_studies_portfolio = CaseStudy::all()->pluck('portfolio_id')->filter();
        // $data['portfolios'] = Portfolio::whereNotIn('id', $case_studies_portfolio)->select('id', 'title')->get();
        $data['portfolios'] = Portfolio::select('id', 'title')->get();
        return view()->first(['admin.caseStudies.caseStudies-form', 'admin.caseStudies.caseStudies-form'], $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // dd($request->all());
        DB::beginTransaction();
        try {
            $rules = [
                'case_study_title' => 'required|max:100',
                'card_content' => 'required|max:1000',
                'images' => 'required|array',
                'logo_images' => 'required|array',
                'description' => 'required',
                'content_images' => 'required|array',
                'website_url' => 'required|max:100',
                'portfolio' => 'required|exists:portfolio,id',
                'isInclusivity' => 'required|in: 0,1',
                'inclusivityContent' => 'nullable',
                'inclusivitySdg' => 'nullable|array',
                'isResilience' => 'required|in: 0,1',
                'resilienceContent' => 'nullable',
                'resilienceSdg' => 'nullable|array',
                'isClimate' => 'required|in: 0,1',
                'climateContent' => 'nullable',
                'climateChangeSdg' => 'nullable|array',            
            ];

            $messages = [
                'case_study_title.required' => 'Case Study title is required.',
                'case_study_title.max' => 'Case Study title must not exceed 100 characters.',
                'card_content.required' => 'Card content is required.',
                'card_content.max' => 'Card content must not exceed 1000 characters.',
                'images.required' => 'At least one image is required.',
                'images.array' => 'Images must be submitted as an array.',
                'logo_images.required' => 'Logo images are required.',
                'logo_images.array' => 'Logo images must be submitted as an array.',
                'description.required' => 'Description is required.',
                'content_images.required' => 'Content images are required.',
                'content_images.array' => 'Content images must be submitted as an array.',
                'website_url.required' => 'Website URL is required.',
                'website_url.max' => 'Website URL must not exceed 100 characters.',
                'portfolio.required' => 'Portfolio selection is required.',
                'portfolio.exists' => 'Selected portfolio does not exist.',
                'isInclusivity.required' => 'Inclusivity status is required.',
                'isInclusivity.in' => 'Inclusivity status must be either 0 or 1.',
                // 'inclusivityContent.required' => 'Inclusivity content is required.',
                // 'inclusivitySdg.required' => 'Inclusivity SDGs are required.',
                // 'inclusivitySdg.array' => 'Inclusivity SDGs must be submitted as an array.',
                'isResilience.required' => 'Resilience status is required.',
                'isResilience.in' => 'Resilience status must be either 0 or 1.',
                // 'resilienceContent.required' => 'Resilience content is required.',
                // 'resilienceSdg.required' => 'Resilience SDGs are required.',
                // 'resilienceSdg.array' => 'Resilience SDGs must be submitted as an array.',
                'isClimate.required' => 'Climate status is required.',
                'isClimate.in' => 'Climate status must be either 0 or 1.',
                // 'climateContent.required' => 'Climate content is required.',
                // 'climateChangeSdg.required' => 'Climate change SDGs are required.',
                // 'climateChangeSdg.array' => 'Climate change SDGs must be submitted as an array.',
            ];
            
            $validator = Validator::make($request->all(), $rules, $messages);

            if($validator->fails()) {
                return response()->json(['status'=>'failed','message'=>'Oops! Few of the details seems to be incomplete.','errors' => $validator->errors()]);
            }

            $article = CaseStudy::where('id',$id)->first();
            if($article) {
                $image = '';
                $imagesize = 0;
                $logoimage = null;
                $logoimagesize = 0;
                $contentimage = null;
                $contentimagesize = 0;
    
                if(!is_numeric($request->images[0])) {
                    $image = $article->card_image;
                    $imagesize = $article->card_image_size;
                } else {
                    if(isset($request->images) && count($request->images) > 0) {
                        foreach ($request->input('images', []) as $file) {
                            $media = Media::findOrFail($file);
                            $image = $media->name;
                            $imagesize = $media->size;
                        }
                    }
                }
    
                if(!is_numeric($request->logo_images[0])) {
                    $logoimage = $article->image;
                    $logoimagesize = $article->image_size;
                } else {
                    if(isset($request->logo_images) && count($request->logo_images) > 0) {
                        foreach ($request->input('logo_images', []) as $file) {
                            $media = Media::findOrFail($file);
                            $logoimage = $media->name;
                            $logoimagesize = $media->size;
                        }
                    }
                }
    
                if(!is_numeric($request->content_images[0])) {
                    $contentimage = $article->case_study_image;
                    $contentimagesize = $article->case_study_image_size;
                } else {
                    if(isset($request->content_images) && count($request->content_images) > 0) {
                        foreach ($request->input('content_images', []) as $file) {
                            $media = Media::findOrFail($file);
                            $contentimage = $media->name;
                            $contentimagesize = $media->size;
                        }
                    }
                }
    
                $inclusivitySdg = implode(',', $request->inclusivitySdg);
                $resilienceSdg = implode(',', $request->resilienceSdg);
                $climateChangeSdg = implode(',', $request->climateChangeSdg);
                
                $data = array(
                    'card_content' => $request->card_content,
                    'card_image' => $image,
                    'card_image_size' => $imagesize,
                    'title' => $request->case_study_title,
                    'header_data' => $request->card_content,
                    'image' => $logoimage,
                    'image_size' => $logoimagesize,
                    'case_study_image' => $contentimage,
                    'case_study_image_size' => $contentimagesize,
                    'content' => $request->description,
                    'user_id' => auth()->user()->id,
                    'is_inclusivity' => $request->isInclusivity,
                    'inclusivity_sdg' => $inclusivitySdg,
                    'inclusivity_content' => $request->inclusivityContent,
                    'is_resilience' => $request->isResilience,
                    'resilience_sdg' => $resilienceSdg,
                    'resilience_content' => $request->resilienceContent,
                    'is_climate_change' => $request->isClimate,
                    'climate_sdg' => $climateChangeSdg,
                    'climage_change_content' => $request->climateContent,
                    'status' => 1,
                    'website_link' => $request->website_url,
                    'has_portfolio' => 1,
                    'portfolio_id' => $request->portfolio,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                );
    
                CaseStudy::where('id',$article->id)->update($data);
            } else {
                return response()->json(['status'=>'failed','message'=>'Case Study not found'], 404);
            }


            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'News '.$request->title.' updated successfully','redirect'=>route('caseStudies.edit', ['caseStudy' => $article->id])]);
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            // $message = $this->modelNotFoundException($exception->getModel());
            $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Exception $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Throwable $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        
        DB::beginTransaction();
        try {
            if(!$request->hasValidSignature()) {
                return response()->json(['status'=>'failed', 'message'=>'Invalid Request']);
            } else {
                $article = CaseStudy::where('id',$id)->first();

                if($article) {

                    if(filled($article->image)) {
                        Storage::disk('public')->delete("assets/caseStudies/caseStudyImage/$article->image");
                    }

                    if(filled($article->card_image)) {
                        Storage::disk('public')->delete("assets/caseStudies/card/$article->card_image");
                    }

                    if(filled($article->case_study_image)) {
                        Storage::disk('public')->delete("assets/caseStudies/detailImage/$article->case_study_image");
                    }

                    CaseStudy::where('id',$id)->delete();

                    DB::commit();
                    return response()->json(['status'=>'success', 'message'=>'Case Study deleted successfully']);
                } else {
                    DB::rollback();
                    $message = "News not found";
                    return response()->json(['status'=>'failed','message'=>$message]);
                }
            }
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            // $message = $this->modelNotFoundException($exception->getModel());
            $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Exception $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Throwable $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        }
    
    }

    public function webCaseStudyList() {
        $data['caseStudies'] = CaseStudy::where('status', 1)->select('id', 'card_content', 'title', 'card_image')->paginate(6);
        // $data['caseStudies'] = collect();
        return view()->first(['web.layouts.case-studies', 'web.layouts.case-studies'], $data);
    }

    public function webCaseStudyDetail($id) {
        $data['caseStudies'] = Casestudy::findOrFail($id);
        $data['sdgs'] = Sdg::all();
        return view()->first(["web.layouts.case-studies-details"], $data);
    }

    public function status(Request $request) {
        DB::beginTransaction();
        try {
            $rules = [
                'checked' => 'required',
            ];

            $messages = [
                'checked.required' => 'Status is required'
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if($validator->fails()) {
                return response()->json(['status'=>'failed','message'=>'Oops! Few of the details seems to be incomplete.','errors' => $validator->errors()]);
            }

            if($request->checked == 1) {
                $status = 1;
                $statusmsg = 'Published';
            } else {
                $status = 2;
                $statusmsg = 'Un-Published';
            }

            CaseStudy::where('id',$request->caseStudy)->update(['status' => $status]);

            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'Case Study '.$statusmsg.' Successfully']);
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            // $message = $this->modelNotFoundException($exception->getModel());
            $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Exception $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Throwable $exception) {
            DB::rollback();
            $message = $exception->getMessage();
            // $message = "Something went wrong! Please try again later";
            return response()->json(['status'=>'failed','message'=>$message]);
        }
    
    }
}
