<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Media;
use App\Models\NewsTag;
use App\Models\NewsContent;
use Illuminate\Support\Str;
use App\Models\PressRelease;
use Illuminate\Http\Request;
use App\Models\NewsNewsTagMapping;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search_article = $request->input('search_article');
        
        $data['articles'] = News::when($search_article, function ($query, $search_article) {
            return $query->where('title', 'like', '%'.$search_article.'%');
        })->orderBy('id','desc')->paginate(10);

        return view()->first(['admin.news.news', 'admin.news.news'], $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['tags'] = NewsTag::all();
        return view()->first(['admin.news.news-form', 'admin.news.news-form'], $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $rules = [
                'articletitle' => 'required|max:100',
                'articletitleslug' => 'required|unique:news,slug',
                'metatitle' => 'required|max:200',
                'metatags' => 'required|max:100',
                'metadescription' => 'required|max:200',
                'description' => 'required',
                'images' => 'required|array',
                'banner_images' => 'nullable|array',
                'banner_checkbox' => 'required|in: 1,2',
                'newsTags' => 'required|array'
            ];

            $messages = [
                'articletitle.required' => 'News title is required',
                'articletitle.max' => 'Max character allowed 100',
                'articletitleslug.required' => "News Slug is required",
                'articletitleslug.unique' => 'This slug is already taken',
                'metatitle.required' => 'Meta Title is required',
                'metatitle.max' => 'Max character allowed 200',
                'metatags.required' => 'Meta Tags is required',
                'metatags.max' => 'Max character allowed 100',
                'metadescription.required' => 'Meta Description is required',
                'metadescription.max' => 'Max character allowed 200',
                'description.required' => 'Description is required',
                'images.required' => 'News image is required',
                'images.array' => 'News image is required',
                'banner_images.array' => 'News image is required',
                'banner_checkbox.required' => 'Banner checkbox is required',
                'banner_checkbox.in' => 'Banner checkbox value must be either 1 or 2',
                'newsTags.required' => 'News Tags is required',
                'newsTags.array' => 'News Tags is required',
            ];

            
            $validator = Validator::make($request->all(), $rules, $messages);

            if($validator->fails()) {
                return response()->json(['status'=>'failed','message'=>'Oops! Few of the details seems to be incomplete.','errors' => $validator->errors()]);
            }

            $image = '';
            $imagesize = 0;
            $bannerimage = null;
            $bannerimagesize = 0;
            $articletitle = Str::of($request->articletitle)->trim();
            $slug = Str::of($articletitle)->slug('-')->lower();

            if(isset($request->images) && count($request->images) > 0) {
                foreach ($request->input('images', []) as $file) {
                    $media = Media::findOrFail($file);
                    $image = $media->name;
                    $imagesize = $media->size;
                }
            }

            if($request->banner_checkbox == 1) {
                if(isset($request->banner_images) && count($request->banner_images) > 0) {
                    foreach ($request->input('banner_images', []) as $file) {
                        $media = Media::findOrFail($file);
                        $bannerimage = $media->name;
                        $bannerimagesize = $media->size;
                    }
                }
            }

            $type = 2;

            if($request->banner_checkbox == 1){
                $type = 1;
            }
            
            $data = array(
                'title' => $articletitle,
                'slug' => $slug,
                'image' => $image,
                'image_size' => $imagesize,
                'banner_image' => $bannerimage,
                'banner_image_size' => $bannerimagesize,
                'user_id' => auth()->user()->id,
                'meta_title' => $request->metatitle,
                'meta_tags' => $request->metatags,
                'meta_description' => $request->metadescription,
                'type' => $type,
            );

            $article_id = News::create($data)->id;

            NewsContent::create(['news_id'=>$article_id,'description'=>$request->description]);

            $newsTags = $request->newsTags;
            $tagData = [];
            foreach($newsTags as $tag) {
                $tagData[] = array(
                    'news_id' => $article_id,
                    'tag_id' => $tag
                );
            }

            NewsNewsTagMapping::insert($tagData);

            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'News '.$request->title.' added successfully','redirect'=>route('news.edit', ['news' => $article_id])]);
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
        $data['article'] = News::with('news_contents', 'news_tags')->findOrFail($id);
        $data['tags'] = NewsTag::all();
        return view()->first(['admin.news.news-form', 'admin.news.news-form'], $data);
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
                'articletitle' => 'required|max:100',
                'articletitleslug' => 'required|max:100|unique:news,slug,' .$id,
                'metatitle' => 'required|max:200',
                'metatags' => 'required|max:100',
                'metadescription' => 'required|max:200',
                'description' => 'required',
                'images' => 'required|array',
                'banner_images' => 'nullable|array',
                'banner_checkbox' => 'required|in: 1,2',
                'newsTags' => 'required|array'
            ];

            $messages = [
                'articletitle.required' => 'News Title is required',
                'articletitle.max' => 'Max character allowed 100',
                'articletitleslug.required' => 'This slug is already taken',
                'articletitleslug.max' => 'Max character allowed 100',
                'articletitleslug.unique' => 'This slug is already taken',
                'metatitle.required' => 'Meta Title is required',
                'metatitle.max' => 'Max character allowed 200',
                'metatags.required' => 'Meta Tags is required',
                'metatags.max' => 'Max character allowed 100',
                'metadescription.required' => 'Meta Description is required',
                'metadescription.max' => 'Max character allowed 200',
                'description.required' => 'Description is required',
                'images.required' => 'Article image is required',
                'images.array' => 'Article image is required',
                'banner_images.array' => 'Article image is required',
                'banner_checkbox.required' => 'Banner checkbox is required',
                'banner_checkbox.in' => 'Banner checkbox value must be either 1 or 2',
                'newsTags.required' => 'News Tags is required',
                'newsTags.array' => 'News Tags is required',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if($validator->fails()) {
                return response()->json(['status'=>'failed','message'=>'Oops! Few of the details seems to be incomplete.','errors' => $validator->errors()]);
            }

            $article = News::where('id',$id)->first();
            if($article) {
                $image = '';
                $imagesize = 0;
                $bannerimage = null;
                $bannerimagesize = 0;
                $articletitle = Str::of($request->articletitle)->trim();
                $slug = Str::of($request->articletitleslug)->slug('-')->lower();
    
                if(!is_numeric($request->images[0])) {
                    $image = $article->image;
                    $imagesize = $article->image_size;
                } else {
                    if(isset($request->images) && count($request->images) > 0) {
                        foreach ($request->input('images', []) as $file) {
                            $media = Media::findOrFail($file);
                            $image = $media->name;
                            $imagesize = $media->size;
                        }
                    }
                }

                if(filled($request->banner_images)){
                    if($request->banner_checkbox == 2){
                        $bannerimage = null;
                        $bannerimagesize = 0;
                    } else {
                        if(!is_numeric($request->banner_images[0])) {
                            $bannerimage = $article->banner_image;
                            $bannerimagesize = $article->banner_image_size;
                        } else {
                            if($request->banner_checkbox == 1) {
                                if(isset($request->banner_images) && count($request->banner_images) > 0) {
                                    foreach ($request->input('banner_images', []) as $file) {
                                        $media = Media::findOrFail($file);
                                        $bannerimage = $media->name;
                                        $bannerimagesize = $media->size;
                                    }
                                }
                            }
                        }
                    }
                }
                
                $type = 2;

                if($request->banner_checkbox == 1){
                    $type = 1;
                }
                $data = array(
                    'title' => $articletitle,
                    'slug' => $slug,
                    'image' => $image,
                    'image_size' => $imagesize,
                    'banner_image' => $bannerimage,
                    'banner_image_size' => $bannerimagesize,
                    'user_id' => auth()->user()->id,
                    'meta_title' => $request->metatitle,
                    'meta_tags' => $request->metatags,
                    'meta_description' => $request->metadescription,
                    'type' => $type,
                );

                News::where('id',$article->id)->update($data);
                NewsContent::where('news_id',$article->id)->delete();
                NewsContent::create(['news_id'=>$article->id,'description'=>$request->description]);
                NewsNewsTagMapping::where('news_id',$article->id)->delete();

                $newsTags = $request->newsTags;
                $tagData = [];
                foreach($newsTags as $tag) {
                    $tagData[] = array(
                        'news_id' => $article->id,
                        'tag_id' => $tag
                    );
                }

                NewsNewsTagMapping::insert($tagData);

            } else {
                return response()->json(['status'=>'failed','message'=>'News not found'], 404);
            }

            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'News '.$request->title.' updated successfully','redirect' => route('news.edit',['news' => $article->id])]);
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
                $article = News::where('id',$id)->first();
                if($article) {

                    if(filled($article->image)) {
                        Storage::disk('public')->delete("assets/images/news/$article->image");
                    }

                    if(filled($article->banner_image)) {
                        Storage::disk('public')->delete("assets/images/news/banner/$article->banner_image");
                    }

                    News::where('id',$id)->delete();
                    NewsNewsTagMapping::where('news_id',$id)->delete();
                    NewsContent::where('news_id',$id)->delete();
                    DB::commit();
                    return response()->json(['status'=>'success', 'message'=>'News deleted successfully']);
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

    public function status(Request $request)
    {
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
            News::where('id',$request->news)->update(['status' => $status]);

            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'News '.$statusmsg.' Successfully']);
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
    public function webNewsList() {
        // $data['news'] = News::where('status', 1)->with('news_contents', 'news_tags')->paginate(6);
        // $data['news'] = collect();
        // $data['pressReleases'] = PressRelease::where('status', 1)->paginate(6);
        // $data['pressReleases'] = collect();

        $currentPage = Paginator::resolveCurrentPage('news_page');
        $data['news'] = News::where('status', 1)
            ->with('news_contents', 'news_tags')
            ->paginate(6, ['*'], 'news_page', $currentPage)
            ->withQueryString();

        $data['pressReleases'] = PressRelease::where('status', 1)
        ->paginate(6)
        ->withQueryString()
        ->setPageName('press_page');

        return view()->first(['web.layouts.news', 'web.layouts.news'], $data);
    }

    public function webNewsDetail($id) {
        $data['news'] = News::with('news_contents', 'news_tags')->findOrFail($id);
        $tagsId = $data['news']->news_tags->pluck('id');
        $data['relatedNews'] = News::where('status', 1)->whereNotIn('id', [$id])
                                ->whereHas('news_tags', function ($query) use ($tagsId) {
                                    $query->whereIn('news_tags.id', $tagsId);
                                })
                                ->with('news_contents', 'news_tags')
                                ->take(3)
                                ->get();
        return view()->first(['web.layouts.news-detail-page', 'web.layouts.news-detail-page'], $data);
    }

    public function getMorePressReleases(Request $request)
    {
        $pressReleases = PressRelease::where('status', 1)->orderBy('created_at', 'desc')->paginate(6) ->withQueryString()
        ->setPageName('press_page');
        $customNextPageUrl = $pressReleases->nextPageUrl()
        ? route('getMorePressReleases') . '?page=' . $pressReleases->currentPage() + 1 : null;

        return response()->json([
            'data' => $pressReleases->items(),
            'next_page_url' => $customNextPageUrl
        ]);
    }
}
