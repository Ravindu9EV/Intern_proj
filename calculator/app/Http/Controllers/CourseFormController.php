<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Facades\Validator;
class CourseFormController extends Controller
{
    //get all
    public function index(){
       
        $courses=Course::all();
        return view('Courses',compact('courses'));
    }

    //Save data
    public function store(Request $request){

        $validated = Validator::make($request->all(),
        [
            'course_name'=>['required','string','max:255','regex:/^[a-zA-Z\s]+$/'],
            'institute'=>['required','string','max:255','regex:/^[a-zA-Z\s]+$/'],
            'subjects'=>'required|array|min:2|max:4',
            'subjects.*'=>'string|max:255'
        ]
        ,
        
        [
            'course_name.regex'=>' Course name can only contain leters and spaces.',
            'institute.regex'=>'Institute name can only contain letters and spaces.',
            'subjects.min'=>'You can select at least 2 subjects.',
            'subjects.max'=>'You can select maximum 4 subjects.'
        ]
    );

        if($validated->fails()){
            return redirect()->back()->withErrors($validated)->withInput();
        }
        
        $subjects=array_slice($request->subjects,0,4);

        //check for null and empty

        $count=0;
        foreach($subjects as $subj){
            
            if($subj==''|| $subj==null){
                $count++;
            }
        }
       // dd($count);
        if($count>2){
            return redirect()->route('course.index')->with('error','Required to select at least 2 subjects');
        }
        $courseData=[
            'course_name'=>$request->course_name,
            'institute'=>$request->institute,
            'subject_1'=>$subjects[0] ?? '',
            'subject_2'=>$subjects[1] ?? '',
            'subject_3'=>$subjects[2] ?? '',
            'subject_4'=>$subjects[3] ?? ''
        ];

        Course::create($courseData);

        return redirect()->back()->with('success','Course Added successfully')->withInput();
    }

    //find data
    public function find(string $id){
        $course=Course::findOrFail($id);
        return view('CourseEdit',compact('course'));
    }

    //update 
    
    public function update(Request $request,string $id){
        $validator=Validator::make($request->all(),[
            'course_name'=>['required','string','max:255','regex:/^[a-zA-Z\s]+$/'],
            'institute'=>['required','string','max:255','regex:/^[a-zA-Z\s]+$/'],
            'subjects'=>'required|array|min:2|max:4',
            'subjects.*'=>'string|max:255'
        ],[
            'subjects.required'=>'Please select at least 2 subjects.',
            'subjects.min'=>'Please select at least 2 subjects.',
            'subjects.max'=>'You can select maximum 4 subjects only.',
            'subjects.*.string'=>'Subject must be a valid text.'
        ]);


        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $course= Course::findOrFail($id);

        $subjects=array_slice($request->subjects,0,4);

        $count=0;
        foreach($subjects as $subj){
            
            if($subj==''|| $subj==null){
                $count++;
            }
        }
       // dd($count);
        if($count>2){
            return redirect()->back()->with('error','Required to select at least 2 subjects')->withInput();
        }

        $courseData=[
            'course_name'=>$request->course_name,
            'institute'=>$request->institute,
            'subject_1'=>$subjects[0] ?? '',
            'subject_2'=>$subjects[1] ?? '',
            'subject_3'=>$subjects[2] ?? '',
            'subject_4'=>$subjects[3] ?? ''
        ];

        $course->update($courseData);

        return redirect()->route('course.index')->with('success','Course updated successfully');
    }

    //update modify
    // public function update(Request $request,string $id){
    //     $validator=Validator::make($request->all(),[
    //         'course_name'=>'required|string|max:255',
    //         'institute'=>'required|string|max:255',
    //         'subjects'=>'required|array|min:2|max:4',
    //         'subjects.*'=>'string|max:255'
    //     ]);

    //     if($validator->fails()){
    //         return redirect()->back()-withErrors($validator)->withInput();
    //     }

    //     $course= Course::findOrFail($id);

    //     $subjects=array_slice($request->subjects,0,4);

    //     $currentSubjects=[
    //         $course->subject_1,
    //         $course->subject_2,
    //         $course->subject_3,
    //         $course->subject_4,

    //     ];

    //     for($i=0;$i<$currentSubjects.length;$i++){
    //         if($course->)
    //     }

    //     $courseData=[
    //         'course_name'=>$request->course_name,
    //         'institute'=>$request->institute,
    //         'subject_1'=>$subjects[0] ?? '',
    //         'subject_2'=>$subjects[1] ?? '',
    //         'subject_3'=>$subjects[2] ?? '',
    //         'subject_4'=>$subjects[3] ?? ''
    //     ];

    //     $course->update($courseData);

    //     return redirect()->route('course.index')->with('success','Course updated successfully');
    // }

    public function destroy(string $id){
        $course=Course::findOrFail($id);
        if($course){
          

            $course->delete();
            return redirect()->route('course.index')->with('success','Successfully Deleted course');
        }
    }
}
