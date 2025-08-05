<?php

namespace App\Http\Controllers;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use App\Rules\Age;
use Validator;
use Illuminate\Support\Facades\DB;
use App\Models\Course;

class CourseController extends Controller
{
    public function index(){


        $data['course'] = Course::whereNull('deleted_at')->get();
        return view('course', compact('data'));


    }
    //Veri eklerken validate etme
    public function courseInsertPost(Request $request){

        $request->validate([
            'course_title' => 'required',
            'course_content' => 'required',
            'course_must' =>   'required',
            'course_confirm' =>   'required',
        ]);


            $course = DB::table('course')->insert([
            'course_title' => request('course_title'),
            'course_content' => request('course_content'),
            'course_must' => request('course_must'),
        ]);

            if($course) {
                return back()->with('status', 'Kurs Ekleme Başarılı');
            }
    }


    //Veri Güncelleme
    public function courseUpdate($id){
             $course = DB::table('course')
            ->where('id', $id)
            ->first();
        $course = DB::table('course')
            ->find(intval($id));

        return view('courseUpdate',compact('course'));

    }

    //Güncellenen Veriyi validate edip yükleme
    public function courseUpdatePost(Request $request,$id){

        $request->validate([
            'course_title' => 'required',
            'course_content' => 'required',
            'course_must' =>   'required',
            'course_confirm' =>   'required',
        ]);

        $course = DB::table('course')
            ->where('id', $id)
            ->update([
            'course_title' => request('course_title'),
            'course_content' => request('course_content'),
            'course_must' => request('course_must'),
        ]);

        if($course) {
            return back()->with('status', 'Güncelleme Başarılı');
        }
    }

    //Veri Silme
    public function courseDelete($id){
        $course = Course::findOrFail($id);
        $course->delete();
        return redirect('/course');
    }

 public function courseInsert(Request $request){

        return view('courseInsert');

     }
}

