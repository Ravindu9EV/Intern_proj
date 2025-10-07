<x-app-layout>


<div style="margin:50px 300px;">
    <h1 style="color:yellow; text-align:center; font-size:35px; margin-bottom:10px;">Edit Course</h1>

    <!-- Success/Messages -->
     @if(session('success'))
     <div style="background: green; color: white; padding: 10px; margin: 10px 0; text-align: center; border-radius: 5px;">
        ❌{{session('error')}}
     </div>
     @endif

     <!-- error -->
      @if($errors->any())
      <div style="background: orange; color: white;  padding: 10px; margin: 10px 0;border-radius: 5px;">
        <strong>Please fix the following errors:</strong>
        <ul>
            @foreach($errors->all() as $error)
            <li>{{$error}}</li>
            @endforeach
        </ul>
      </div>
      @endif

    <form action="{{route('course.update',$course->id)}}" method="POST" style="background-color:blue; padding: 30px 50px;">
        @csrf
        @method('PATCH')
        <div class="row" style="display:row; margin:16px;">
        <label for="" style="color:white;">Course Name</label>
        <input type="text" name="course_name" id="course_name"  value="{{old('course_name',$course->course_name)}}">
        
        </div>
        <div class="row" style="display:row; margin:16px;">
            <label for="institute" name="institute" style="color:white" >Institute</label>
            <input type="text" name="institute" id="institute" style=" margin:36px;" value="{{old('institute',$course->institute)}}">
        </div>
        <div class="row" style="display:row;">
            <div class="row" style="margin-bottom:10px; margin-top:20px;"><label for="" style="color:white;">Select 4 Subjects</label><span style="color:gray;">(Atleast You should select 2 subjects and not more than 4)</span></div>
           


           
            <div class="row" >
               
            <input type="checkbox" name="subjects[]" value="Aaa Subject" style="color:white;" id="subject_1" {{in_array('Aaa Subject',old('subjects',[$course->subject_1,$course->subject_2,$course->subject_3,$course->subject_4])) ? 'checked': ''}}>
            <label for="subject_1" style="color:white;">Aaa Subject</label>
            </div>
            <div class="row">
                <input type="checkbox" name="subjects[]"  id="subject_2" value="Aab Subject"  {{in_array('Aab Subject',old('subjects',[$course->subject_1,$course->subject_2,$course->subject_3,$course->subject_4])) ? 'checked': ''}}>
                <label for="" style="color:white;">Aab Subject</label> 
            </div>
            <div class="row">
               
            <input type="checkbox" name="subjects[]"  id="subject_3" value="Aac Subject" {{in_array('Aac Subject',old('subjects',[$course->subject_1,$course->subject_2,$course->subject_3,$course->subject_4])) ? 'checked': ''}}>
             <label for="subject_3" style="color:white;">Aac Subject</label>
            </div>
            <div class="row">
                <input type="checkbox" name="subjects[]"  id="subject_4" value="Aad Subject"  {{in_array('Aad Subject',old('subjects',[$course->subject_1,$course->subject_2,$course->subject_3,$course->subject_4])) ? 'checked': ''}}>
                <label for="subject_4" style="color:white;" >Aad Subject</label>
                 
            </div>
            <div class="row">
               
                <input type="checkbox" name="subjects[]"  id="subject_5" value="Abb Subject"  {{in_array('Abb Subject',old('subjects',[$course->subject_1,$course->subject_2,$course->subject_3,$course->subject_4])) ? 'checked': ''}}>
                <label for="subject_5" style="color:white;">Abb Subject</label>
            </div>
            <div class="row">
                <input type="checkbox" name="subjects[]"  id="subject_6" value="Abc Subject"  {{in_array('Abc Subject',old('subjects',[$course->subject_1,$course->subject_2,$course->subject_3,$course->subject_4])) ? 'checked': ''}}>
                <label for="subject_6" style="color:white;">Abc Subject</label>
                 
            </div>
            <div class="row">
               
            <input type="checkbox" name="subjects[]"  id="subject_7" value="Abd Subject"  {{in_array('Abd Subject',old('subjects',[$course->subject_1,$course->subject_2,$course->subject_3,$course->subject_4])) ? 'checked': ''}}>
             <label for="subject_7" style="color:white;">Abd Subject</label>
            </div>
            <div class="row">
                <input type="checkbox" name="subjects[]" value="Abe Subject"  id="subject_8"  {{in_array('Abe Subject',old('subjects',[$course->subject_1,$course->subject_2,$course->subject_3,$course->subject_4])) ? 'checked': ''}}>
                <label for="subject_8" style="color:white;">Abe Subject</label>
                 
            </div>
              
            
        </div>
        <button type="submit" style="margin-left:250px; background-color: white; padding: 5px;">Update Course</button>
    </form>

</div>
</x-app-layout>