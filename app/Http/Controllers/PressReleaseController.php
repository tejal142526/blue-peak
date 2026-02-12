<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Support\Str;
use App\Models\PressRelease;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PressReleaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search_article = $request->input('search_article');
        
        $data['articles'] = PressRelease::when($search_article, function ($query, $search_article) {
            return $query->where('title', 'like', '%'.$search_article.'%');
        })->orderBy('id','desc')->paginate(10);
        return view()->first(['admin.pressRelease.pressRelease', 'admin.pressRelease.pressRelease'], $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view()->first(['admin.pressRelease.pressRelease-form', 'admin.pressRelease.pressRelease-form']);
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
                'description' => 'required',
                'images' => 'required|array',
                'link' => 'required|max:150'
            ];

            $messages = [
                'articletitle.required' => 'News title is required',
                'articletitle.max' => 'Max character allowed 100',
                'description.required' => 'Description is required',
                'images.required' => 'News image is required',
                'images.array' => 'News image is required',
                'link.required' => "Url is required",
                'link.max' => "Max character allowed 150"
            ];

            
            $validator = Validator::make($request->all(), $rules, $messages);

            if($validator->fails()) {
                return response()->json(['status'=>'failed','message'=>'Oops! Few of the details seems to be incomplete.','errors' => $validator->errors()]);
            }

            $image = '';
            $imagesize = 0;
            $articletitle = Str::of($request->articletitle)->trim();

            if(isset($request->images) && count($request->images) > 0) {
                foreach ($request->input('images', []) as $file) {
                    $media = Media::findOrFail($file);
                    $image = $media->name;
                    $imagesize = $media->size;
                }
            }

            $data = array(
                'title' => $articletitle,
                'image' => $image,
                'image_size' => $imagesize,
                'content' => $request->description,
                'url' => $request->link,
            );

            $article_id = PressRelease::create($data)->id;

            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'Press Release '.$request->title.' added successfully','redirect'=>route('pressRelease.edit', ['pressRelease' => $article_id])]);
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
        $data['article'] = PressRelease::findOrFail($id);
        return view()->first(['admin.pressRelease.pressRelease-form', 'admin.pressRelease.pressRelease-form'], $data);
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
                'description' => 'required',
                'images' => 'required|array',
                'link' => 'required|max:150'
            ];

            $messages = [
                'articletitle.required' => 'News Title is required',
                'articletitle.max' => 'Max character allowed 100',
                'description.required' => 'Description is required',
                'images.required' => 'Article image is required',
                'images.array' => 'Article image is required',
                'link.required' => "Url is required",
                'link.max' => "Max character allowed 150"
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if($validator->fails()) {
                return response()->json(['status'=>'failed','message'=>'Oops! Few of the details seems to be incomplete.','errors' => $validator->errors()]);
            }

            $article = PressRelease::where('id',$id)->first();
            if($article) {
                $image = '';
                $imagesize = 0;
                $articletitle = Str::of($request->articletitle)->trim();
    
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
                
                $data = array(
                    'title' => $articletitle,
                    'image' => $image,
                    'image_size' => $imagesize,
                    'content' => $request->description,
                    'url' => $request->link,
                );

                PressRelease::where('id',$article->id)->update($data);

            } else {
                return response()->json(['status'=>'failed','message'=>'News not found'], 404);
            }

            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'News '.$request->title.' updated successfully','redirect' => route('pressRelease.edit',['pressRelease' => $article->id])]);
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
                $article = PressRelease::where('id',$id)->first();
                if($article) {

                    if(filled($article->image)) {
                        Storage::disk('public')->delete("assets/images/pressRelease/$article->image");
                    }

                    $article->delete();
                    DB::commit();
                    return response()->json(['status'=>'success', 'message'=>'Press Release deleted successfully']);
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
            PressRelease::where('id',$request->pressRelease)->update(['status' => $status]);

            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'Press Release '.$statusmsg.' Successfully']);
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

    public function pressReleasesList() {
        $data['pressReleases'] = PressRelease::where('status', 1)->paginate(6);
        // return view()->first(['web.layouts', 'web.layouts'], $data);
    }
}
