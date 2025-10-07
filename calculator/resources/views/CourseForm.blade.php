<!-- <x-app-layout> -->
<div>
<h1 style="color:yellow; text-align:center; ">CourseForm</h1>
<!-- success message -->
@if(session('success'))
<div style="background: green; color: white; padding: 10px; margin: 10px 300px; text-align: center;">
    {{session('success')}}
</div>
@endif

<!-- Error message -->
@if($errors->any())
<div style="background: orange; color: white; padding: 10px; margin:10px 300px;">
    <ul>
        @foreach($errors->all() as $error)
        <li>{{$error}}</li>
        @endforeach
    </ul>

</div>
@endif
<div class="course-form" style="background-color:blue; padding:50px 80px; width:60%; height:500px; margin:50px 300px;">
    <form action="{{route('course.store')}}" method="POST">
        @csrf
        <div class="row" style="display:row; margin:16px;">
        <label for="" style="color:white; ">Course Name</label>
        <input type="text" name="course_name" id="course_name" style="margin-left:6px; width:280px; height: 35px;">
        
        </div>
        <div class="row " style="display:row; margin:16px;"> 
            <label for="institute" style="color:white">Institute</label>
            <input type="text" name="institute" id="institute" style="margin-left:42px; width:280px; height: 35px;">
        </div>
        <div class="row" style="display:row; margin:16px;">
            <div class="row" style="margin-bottom:10px; margin-top:20px;"><label for="" style="color:white;">Select 4 Subjects</label><span style="color:gray;">(Atleast You should select 2 subjects and not more than 4)</span></div>
            <div class="row" >
               
            <input type="checkbox" name="subjects[]" value="Aaa Subject" style="color:white;" id="subject_1" {{in_array('Aaa Subject',old('subjects',[])) ? 'checked': ''}}>
            <label for="subject_1" style="color:white;">Aaa Subject</label>
            </div>
            <div class="row">
                <input type="checkbox" name="subjects[]"  id="subject_2" value="Aab Subject"  {{in_array('Aab Subject',old('subjects',[])) ? 'checked': ''}}>
                <label for="" style="color:white;">Aab Subject</label> 
            </div>
            <div class="row">
               
            <input type="checkbox" name="subjects[]"  id="subject_3" value="Aac Subject" {{in_array('Aac Subject',old('subjects',[])) ? 'checked': ''}}>
             <label for="subject_3" style="color:white;">Aac Subject</label>
            </div>
            <div class="row">
                <input type="checkbox" name="subjects[]"  id="subject_4" value="Aad Subject">
                 <label for="subject_4" style="color:white;" >Aad Subject</label>
                 
            </div>
            <div class="row">
               
                <input type="checkbox" name="subjects[]"  id="subject_5" value="Abb Subject">
                <label for="subject_5" style="color:white;">Abb Subject</label>
            </div>
            <div class="row">
                <input type="checkbox" name="subjects[]"  id="subject_6" value="Abc Subject">
                <label for="subject_6" style="color:white;">Abc Subject</label>
                 
            </div>
            <div class="row">
               
            <input type="checkbox" name="subjects[]"  id="subject_7" value="Abd Subject">
             <label for="subject_7" style="color:white;">Abd Subject</label>
            </div>
            <div class="row">
                <input type="checkbox" name="subjects[]" value="Abe Subject" id="subject_8">
                <label for="subject_8" style="color:white;">Abe Subject</label>
            </div>
              
            
        </div>
        <button type="submit" style="background-color:white; border-radius:5px; padding:4px 8px; margin-left:200px; margin-left: 320px;">Create Course</button>
    </form>
</div>
</div>
<!-- </x-app-layout> -->