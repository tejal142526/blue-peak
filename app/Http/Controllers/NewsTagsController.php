<?php

namespace App\Http\Controllers;

use App\Models\NewsTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class NewsTagsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search_article = $request->input('search_article');
        
        $data['tags'] = NewsTag::when($search_article, function ($query, $search_article) {
            return $query->where('name', 'like', "%$search_article%");
        })->orderBy('id','desc')->paginate(10);

        return view()->first(['admin.newsTags.newsTags', 'admin.newsTags.newsTags'], $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view()->first(['admin.newsTags.newsTags-form', 'admin.newsTags.newsTags-form']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $rules = [
                'tagName' => 'required|max:100',
            ];

            $messages = [
                'tagName.required' => 'Tag Name is required',
                'tagName.max' => 'Max character allowed 100',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if($validator->fails()) {
                return response()->json(['status'=>'failed','message'=>'Oops! Few of the details seems to be incomplete.','errors' => $validator->errors()]);
            }

            $tagName = $request->tagName;
            $tag = NewsTag::create(['name' => $tagName])->id;

            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'News Tag added successfully','redirect'=>route('newsTags.edit', ['newsTag' => $tag])]);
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
        $data['tag'] = NewsTag::findOrFail($id);
        return view()->first(['admin.newsTags.newsTags-form', 'admin.newsTags.newsTags-form'], $data);
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        DB::beginTransaction();
        try {
            $rules = [
                'tagName' => 'required|max:100',
            ];

            $messages = [
                'tagName.required' => 'Tag Name is required',
                'tagName.max' => 'Max character allowed 100',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if($validator->fails()) {
                return response()->json(['status'=>'failed','message'=>'Oops! Few of the details seems to be incomplete.','errors' => $validator->errors()]);
            }

            $tagName = $request->tagName;
            $tag = NewsTag::find($id);
            if($tag) {
                $tag->update([
                    'name' => $tagName
                ]);
            } else {
                return response()->json(['status'=>'failed','message'=>'Tag not found'], 404);
            }

            DB::commit();
            return response()->json(['status'=>'success', 'message'=> 'News Tag updated successfully','redirect' => route('newsTags.edit',['newsTag' => $tag->id])]);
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
                $tag = NewsTag::find($id);

                if($tag) {
                    $tag->delete();
                    DB::commit();
                    return response()->json(['status'=>'success', 'message'=>'News Tag deleted successfully']);
                } else {
                    DB::rollback();
                    $message = "News Tag not found";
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
}
