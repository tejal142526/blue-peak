<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Fund;
use App\Models\News;
use App\Models\User;
use App\Models\Media;
use App\Models\Country;
use App\Models\Industry;
use App\Models\CaseStudy;
use App\Models\ContactUs;
use App\Models\Portfolio;
use App\Models\YourDetail;
use App\Traits\HelperTrait;
use App\Rules\RecaptchaRule;
use Illuminate\Http\Request;
use App\Mail\ExternalGrievance;
use App\Models\GrievanceDetail;
use App\Exports\ContactUsExport;
use App\Exports\GrievanceExport;
use App\Models\InternalGrievance;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PersonalDetailsExport;
use Illuminate\Support\Facades\Storage;
use App\Exports\internalGrievanceExport;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class WebController extends Controller
{
    use HelperTrait;
    public $validationErrorStatus = 400;
    public $internalServerErrorStatus = 500;
    public function grievanceData(Request $request) {
        DB::beginTransaction();
        try {
            $rules = [
                'investmentname' => 'required|max:100',
                'involvedcompanies' => 'required|max:100',
                'location' => 'required|max:100',
                'affectedpeople' => 'required|max:100',
                'situationdetail' => 'required|max:500',
                'actions' => 'required|max:500',
                'resolveproblem' => 'required|max:100',
                'attachments' => 'nullable|array',
                'attachments.*' => 'file|mimes:jpg,jpeg,png,gif,bmp,svg,webp,mp3,wav,ogg,mp4,mov,avi,mpeg,pdf|max:2048',
                'g-recaptcha-response' => ['required', new RecaptchaRule()],
                'name' => 'nullable|max:100',
                'email' => 'nullable|email|max:100',
                'phone_number' => 'nullable|max:20|regex:/^[\d\s\-\+\(\)]+$/',
                'company' => 'nullable|max:100',
                'address' => 'nullable|max:500',
                'country' => 'nullable|max:100',
            ];

            $messages = [
                'investmentname.required' => 'Investment name is required',
                'investmentname.max' => 'Max character allowed 100',
                'involvedcompanies.required' => "Involved Companies is required",
                'involvedcompanies.max' => 'Max character allowed 100',
                'location.required' => "Location is required",
                'location.max' => 'Max character allowed 100',
                'affectedpeople.required' => "Affected people is required",
                'affectedpeople.max' => 'Max character allowed 100',
                'situationdetail.required' => "Situation Detail is required",
                'situationdetail.max' => 'Max character allowed 500',
                'actions.required' => "Actions is required",
                'actions.max' => 'Max character allowed 500',
                'resolveproblem.required' => "This field is required",
                'resolveproblem.max' => 'Max character allowed 100',
                'attachments.*.file' => 'Each attachment must be a valid file.',
                'attachments.*.mimes' => 'Uploaded file type not correct',
                'attachments.*.max' => 'Each attachment must not exceed 2 MB in size.',
                'g-recaptcha-response.required' => 'Please complete the reCAPTCHA',
                'name.max' => 'Max character allowed 100',
                'email.email' => "Please give a valid email",
                'email.max' => 'Max character allowed 100',
                'phone_number.max' => 'Max character allowed 20',
                'phone_number.regex' => 'Please give a valid phone number',
                'company.max' => 'Max character allowed 100',
                'address.max' => 'Max character allowed 500',
                'country.max' => 'Max character allowed 100',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if($validator->fails()) {
                return response()->json(['status'=>'failed','message'=>'Oops! Few of the details seems to be incomplete.','errors' => $validator->errors()]);
            }

            $filenames = [];

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $name = $file->hashName();
                    Storage::disk('public')->putFileAs('assets/grievance/', $file, $name);
                    $filenames[] = $name;
                }
            }

            $filenameString = empty($filenames) ? null : implode(',', $filenames);

            $data = [
                'investment_project' => $request->investmentname,
                'involved_companies' => $request->involvedcompanies,
                'location' => $request->location,
                'affected_people' => $request->affectedpeople,
                'situation_detail' => $request->situationdetail,
                'actions' => $request->actions,
                'resolve_problem' => $request->resolveproblem,
                'attachments' => $filenameString
            ];

            $externalGrievance = GrievanceDetail::create($data);

            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'company' => $request->company,
                'address' => $request->address,
                'country' => $request->country,
                'grievance_details_id' => $externalGrievance->id,
            ];

            // Using like this since not want to store in the db when there is no data filled
            $filteredData = array_filter($data, function ($value) {
                return !is_null($value) && $value !== '';
            });
            
            if (!empty($filteredData)) {
                $detail = YourDetail::create($data);
            }

            $mailData = [
                'investment_project' => @$externalGrievance->investment_project ?? "-",
                'involved_companies' => @$externalGrievance->involved_companies ?? "-",
                'location' => @$externalGrievance->location ?? "-",
                'affected_people' => @$externalGrievance->affected_people ?? "-",
                'situation_detail' => @$externalGrievance->situation_detail ?? "-",
                'actions' => @$externalGrievance->actions ?? "-",
                'resolve_problem' => @$externalGrievance->resolve_problem ?? "-",
                'name' => @$detail->name ?? "-",
                'email' => @$detail->email ?? "-",
                'phone_number' => @$detail->phone_number ?? "-",
                'company' => @$detail->company ?? "-",
                'address' => @$detail->address ?? "-",
                'country' => @$detail->country ?? "-",
            ];

            Mail::to(config('services.otp.email'))->send(new ExternalGrievance($mailData));
            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'Form Submitted successfully']);
        } catch (ModelNotFoundException $exception) {
            DB::rollBack();
            $message = "Something went wrong!";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Exception $exception) {
            DB::rollBack();
            $message = $exception->getMessage();
            // $message = "Something went wrong!!";
            return response()->json(['status'=>'failed','message'=>$message]);
        } catch (\Throwable $exception) {
            DB::rollBack();
            $message = $exception->getMessage();
            // $message = "Something went wrong!!!";
            return response()->json(['status'=>'failed','message'=>$message]);
        }
    }

    // public function yourDetailsData(Request $request) {
    //     // dd($request->all());
    //     DB::beginTransaction();
    //     try {
    //         $rules = [
    //             'name' => 'nullable|max:100',
    //             'email' => 'nullable|email|max:100',
    //             'phone_number' => 'nullable|max:20|regex:/^[\d\s\-\+\(\)]+$/',
    //             'company' => 'nullable|max:100',
    //             'address' => 'nullable|max:300',
    //             'country' => 'nullable|max:100',
    //             'g-recaptcha-response' => ['required', new RecaptchaRule()],
    //         ];

    //         $messages = [
    //             'name.max' => 'Max character allowed 100',
    //             'email.email' => "Please give a valid email",
    //             'email.max' => 'Max character allowed 100',
    //             'phone_number.max' => 'Max character allowed 20',
    //             'phone_number.regex' => 'Please give a valid phone number',
    //             'company.max' => 'Max character allowed 100',
    //             'address.max' => 'Max character allowed 300',
    //             'country.max' => 'Max character allowed 100',
    //             'g-recaptcha-response.required' => 'Please complete the reCAPTCHA',
    //         ];

    //         $validator = Validator::make($request->all(), $rules, $messages);

    //         if($validator->fails()) {
    //             return response()->json(['status'=>'failed','message'=>'Oops! Few of the details seems to be incomplete.','errors' => $validator->errors()]);
    //         }

    //         $data = [
    //             'name' => $request->name,
    //             'email' => $request->email,
    //             'phone_number' => $request->phone_number,
    //             'company' => $request->company,
    //             'address' => $request->address,
    //             'country' => $request->country,
    //         ];

    //         // Using like this since not want to store in the db when there is no data filled
    //         $filteredData = array_filter($data, function ($value) {
    //             return !is_null($value) && $value !== '';
    //         });

    //         if (!empty($filteredData)) {
    //             YourDetail::create($data);
    //         }
            
    //         DB::commit();
    //         return response()->json(['status'=>'success', 'message'=>'Form Submitted successfully']);
    //     } catch (ModelNotFoundException $exception) {
    //         $message = "Something went wrong!";
    //         return response()->json(['status'=>'failed','message'=>$message]);
    //     } catch (\Exception $exception) {
    //         $message = $exception->getMessage();
    //         // $message = "Something went wrong!!";
    //         return response()->json(['status'=>'failed','message'=>$message]);
    //     } catch (\Throwable $exception) {
    //         $message = $exception->getMessage();
    //         // $message = "Something went wrong!!!";
    //         return response()->json(['status'=>'failed','message'=>$message]);
    //     }
    // }

    public function showGrievanceData(){
        $data['grievance'] = GrievanceDetail::orderBy('id','desc')->with('your_details')->paginate(10);
        return view('admin.grievance', $data);
    }

    public function grievanceDataExport(Request $request) {
        try{
            $rules = [
                'date1' => 'required|date',
                'date2' => 'required|date'
            ];
    
            $messages = [
                'date1.required' => 'Date 1 is required',
                'date1.date' => 'Date 1 must be a valid date',
                'date2.required' => 'Date 2 address is required',
                'date2.date' => 'Date 2 must be a valid date',
            ];
    
            $validator = Validator::make($request->all(), $rules, $messages);
    
            if($validator->fails()) {
                return $this->createMessageResponse(True, 'Validation Error', $validator->errors(), $this->validationErrorStatus);
            }
    
            $date1 = $request->date1;
            $date2 = $request->date2;
    
            $date1 = Carbon::parse($date1)->startOfDay();
            $date2 = Carbon::parse($date2)->endOfDay();
            
            // $grievanceData = GrievanceDetail::whereBetween('created_at', [$date1, $date2])->with('your_details')->
            // select('investment_project', 'involved_companies', 'location', 'affected_people', 'situation_detail', 'actions', 'resolve_problem','attachments', 'grievance_details_id', 'created_at')->orderBy('id', 'desc')->get();

            $grievanceData = GrievanceDetail::with('your_details')->whereBetween('created_at', [$date1, $date2])->orderBy('id', 'desc')->get();
    
            return Excel::download(new GrievanceExport($grievanceData), 'grievance.xlsx');

        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            $data = [];
            $message = $this->modelNotFoundException($exception->getModel());
            return $this->errorResponse($data, $message, $this->validationErrorStatus);
        } catch (\Exception $exception) {
            DB::rollback();
            $data = [];
            $message = $exception->getMessage();
            // $message = "Something went wrong!";
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        } catch (\Throwable $exception) {
            DB::rollback();
            $data = [];
            $message = $exception->getMessage();
            // $message = "Something went wrong!";
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        }
    }


    public function peopleData($id){
        $json = file_get_contents(public_path('assets/js/peopleData.json'));
        $people = json_decode($json, true);

        if (!isset($people[$id])) {
            abort(404);
        }
    
        $member = $people[$id];
    
        return view('web.layouts.people-details', compact('member'));
    }

    public function contactUs(Request $request) {
        DB::beginTransaction();
        try {
            $rules = [
                'name' => 'required|max:100',
                'email' => 'required|max:100',
                'phone_number' => 'required|max:20',
                'query_request' => 'required|max:100',
                'message' => 'required|max:500',
                'g-recaptcha-response' => ['required', new RecaptchaRule()],
            ];

            $messages = [
                'name.required' => 'Name is required',
                'name.max' => 'Max character allowed 100',
                'email.required' => 'Email is required',
                'email.max' => 'Max character allowed 100',
                'phone.required' => 'Phone is required',
                'phone.max' => 'Max character allowed 20',
                'query.required' => 'Investment name is required',
                'query.max' => 'Max character allowed 100',
                'message.required' => 'Message is required',
                'message.max' => 'Max character allowed 500',
                'g-recaptcha-response.required' => 'Please complete the reCAPTCHA',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if($validator->fails()) {
                return response()->json(['status'=>'failed','message'=>'Oops! Few of the details seems to be incomplete.','errors' => $validator->errors()]);
            }

            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'query' => $request->query_request,
                'message' => $request->message,
            ];

            ContactUs::create($data);

            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'Form Submitted successfully']);

        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            $data = [];
            $message = $this->modelNotFoundException($exception->getModel());
            return $this->errorResponse($data, $message, $this->validationErrorStatus);
        } catch (\Exception $exception) {
            DB::rollback();
            $data = [];
            $message = $exception->getMessage();
            // $message = "Something went wrong!";
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        } catch (\Throwable $exception) {
            DB::rollback();
            $data = [];
            $message = $exception->getMessage();
            // $message = "Something went wrong!";
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        }
    }

    public function webPortfolio(Request $request) {
        $status = $request->query('status', 'all');
        $funds = $request->query('funds', 'all');
        $industries = $request->query('industries', 'all');

        // $data['portfolio'] = Portfolio::where('status', 1)->paginate(6);
        $data['portfolio'] = Portfolio::where('status', 1)
        ->when($status != 'all', function($query) use($status){
            return $query->where('portfolio_status', $status);
        })
        ->when($funds != 'all', function($query) use($funds){
            return $query->where('fund_id', $funds);
        })
        ->when($industries !== 'all', function ($query) use ($industries) {
            return $query->whereHas('industries', function ($q) use ($industries) {
                $q->where('industries.id', $industries);
            });
        })->orderBy('investment_date', 'asc')
        ->paginate(6);
        // $data['portfolio'] = collect();

        $data['industries'] = Industry::all();
        $data['funds'] = Fund::all();
        return view('web.layouts.portfolio', $data);
    }

    public function webPortfolioDetail($id) {
        $data['portfolio'] = Portfolio::with('countries_portfolios.country')->findOrFail($id);
        $countries_id = $data['portfolio']->countries_portfolios()->pluck('country_id');        
        $data['countries'] = Country::whereIn('id', $countries_id)->pluck('country_name')->toArray();
        return view('web.layouts.portfolio-details', $data);
    }

    public function home() {
        $data['portfolio'] = Portfolio::where('status', 1)->limit(9)->get();
        // $data['portfolio'] = collect();
        $data['news'] = News::where('status', 1)->where('type', 1)->get();
        return view('web.layouts.home', $data);
    }

    public function internalGrievanceSubmit(Request $request) {
        DB::beginTransaction();
        try {
            $rules = [
                'situation_detail' => 'required|max:500',
                'g-recaptcha-response' => ['required', new RecaptchaRule()],
            ];

            $messages = [
                'situation_detail.required' => 'Situation Detail is required',
                'situation_detail.max' => 'Max character allowed 1000',
                'g-recaptcha-response.required' => 'Please complete the reCAPTCHA',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if($validator->fails()) {
                return response()->json(['status'=>'failed','message'=>'Oops! Few of the details seems to be incomplete.','errors' => $validator->errors()]);
            }

            $data = [
                'situation_detail' => $request->situation_detail,
            ];

            $internalGrievance = InternalGrievance::create($data);

            $mailData = [
                'internal_grievance' => @$internalGrievance->situation_detail ?? "-",
            ];

            Mail::to(config('services.otp.email'))->send(new \App\Mail\InternalGrievance($mailData));
            DB::commit();
            return response()->json(['status'=>'success', 'message'=>'Form Submitted successfully']);
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            $data = [];
            $message = $this->modelNotFoundException($exception->getModel());
            return $this->errorResponse($data, $message, $this->validationErrorStatus);
        } catch (\Exception $exception) {
            DB::rollback();
            $data = [];
            $message = $exception->getMessage();
            // $message = "Something went wrong!";
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        } catch (\Throwable $exception) {
            DB::rollback();
            $data = [];
            $message = $exception->getMessage();
            // $message = "Something went wrong!";
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        }
    }

    public function impactStrategy() {
        $data['caseStudy'] = CaseStudy::where('status', 1)->limit(9)->get();
        // $data['caseStudy'] = collect();
        return view('web.layouts.impact-strategy', $data);
    }

    public function contactUsData() {
        $data['contactUs'] = ContactUs::orderBy('id','desc')->paginate(10);
        return view('admin.contactUs', $data);
    }

    public function contactUsDataExport(Request $request) {
        try{
            $rules = [
                'date1' => 'required|date',
                'date2' => 'required|date'
            ];
    
            $messages = [
                'date1.required' => 'Date 1 is required',
                'date1.date' => 'Date 1 must be a valid date',
                'date2.required' => 'Date 2 address is required',
                'date2.date' => 'Date 2 must be a valid date',
            ];
    
            $validator = Validator::make($request->all(), $rules, $messages);
    
            if($validator->fails()) {
                return $this->createMessageResponse(True, 'Validation Error', $validator->errors(), $this->validationErrorStatus);
            }
    
            $date1 = $request->date1;
            $date2 = $request->date2;
    
            $date1 = Carbon::parse($date1)->startOfDay();
            $date2 = Carbon::parse($date2)->endOfDay();
            
            $grievanceData = ContactUs::whereBetween('created_at', [$date1, $date2])->
            select('name', 'email', 'phone_number', 'query', 'message', 'created_at')->orderBy('id', 'desc')->get();
    
            return Excel::download(new ContactUsExport($grievanceData), 'contact_us.xlsx');

        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            $data = [];
            $message = $this->modelNotFoundException($exception->getModel());
            return $this->errorResponse($data, $message, $this->validationErrorStatus);
        } catch (\Exception $exception) {
            DB::rollback();
            $data = [];
            $message = $exception->getMessage();
            // $message = "Something went wrong!";
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        } catch (\Throwable $exception) {
            DB::rollback();
            $data = [];
            $message = $exception->getMessage();
            // $message = "Something went wrong!";
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        }
    }

    public function internalGrievance() {
        $data['grievance'] = InternalGrievance::orderBy('id','desc')->paginate(10);
        return view('admin.internalGrievance', $data);
    }

    public function internalGrievanceDataExport(Request $request) {
        try{
            $rules = [
                'date1' => 'required|date',
                'date2' => 'required|date'
            ];
    
            $messages = [
                'date1.required' => 'Date 1 is required',
                'date1.date' => 'Date 1 must be a valid date',
                'date2.required' => 'Date 2 address is required',
                'date2.date' => 'Date 2 must be a valid date',
            ];
    
            $validator = Validator::make($request->all(), $rules, $messages);
    
            if($validator->fails()) {
                return $this->createMessageResponse(True, 'Validation Error', $validator->errors(), $this->validationErrorStatus);
            }
    
            $date1 = $request->date1;
            $date2 = $request->date2;
    
            $date1 = Carbon::parse($date1)->startOfDay();
            $date2 = Carbon::parse($date2)->endOfDay();
            
            $grievanceData = InternalGrievance::whereBetween('created_at', [$date1, $date2])->
            select('situation_detail', 'created_at')->orderBy('id', 'desc')->get();
    
            return Excel::download(new internalGrievanceExport($grievanceData), 'internal_grievance.xlsx');

        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            $data = [];
            $message = $this->modelNotFoundException($exception->getModel());
            return $this->errorResponse($data, $message, $this->validationErrorStatus);
        } catch (\Exception $exception) {
            DB::rollback();
            $data = [];
            $message = $exception->getMessage();
            // $message = "Something went wrong!";
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        } catch (\Throwable $exception) {
            DB::rollback();
            $data = [];
            $message = $exception->getMessage();
            // $message = "Something went wrong!";
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        }
    }

    public function passwordChange() {
        return view('admin.passwordChange');
    }

    public function passwordSubmit(Request $request) {
        // dd($request->all());
        DB::beginTransaction();
        try {
            $rules = [
                'password' => 'required|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
                'password_confirmation' => 'required|same:password'
            ];
    
            $messages = [
                'password.required' => 'The password field is required.',
                'password.min' => 'Password must be at least 8 characters long.',
                'password.regex' => 'Password must include at least one lowercase letter, one uppercase letter, one number, and one special character.',
                'password_confirmation.same' => 'Password confirmation does not match.'
            ];
    
            $validator = Validator::make($request->all(), $rules, $messages);
    
            if($validator->fails()) {
                DB::rollBack();
                return redirect()->back()->withErrors($validator)->withInput();
            }

            User::where('email', config('services.grievance_email.email'))->update([
                'password' => Hash::make($request->password)
            ]);

            DB::commit();
            return redirect()->route('passwordChange')->with('success', 'Password updated successfully!');
        } catch (ModelNotFoundException $exception) {
            DB::rollback();
            $data = [];
            $message = $this->modelNotFoundException($exception->getModel());
            return $this->errorResponse($data, $message, $this->validationErrorStatus);
        } catch (\Exception $exception) {
            DB::rollback();
            $data = [];
            $message = $exception->getMessage();
            // $message = "Something went wrong!";
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        } catch (\Throwable $exception) {
            DB::rollback();
            $data = [];
            $message = $exception->getMessage();
            // $message = "Something went wrong!";
            return $this->errorResponse($data, $message, $this->internalServerErrorStatus);
        }
    }
}
