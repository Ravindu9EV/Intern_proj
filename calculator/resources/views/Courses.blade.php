<x-app-layout>
<div>
    <h1 style="color:rgba(120,202,299,100); font-weight: 800; font-size:35px; text-align:center;">Courses</h1>

<!-- Success message -->
 @if(session('success'))
 <div id="successMessage" style="background: green; color: white; padding: 12px; margin: 20px 140px; text-align: center; border-radius: 5px; font-weight: bold;">
    ✅{{session('success')}}
 </div>
@endif
    <div class="c-table" style="margin:80px 140px; margin-top:90px;">
        <table >
           
            <thead style="border: 1px solid white;">
                 <th style="border: 1px solid white; color:white; padding:6px 14px">ID</th>
                <th style="border: 1px solid white; color:white; padding:6px 14px">Course Name</th>
                <th style="border: 1px solid white; color:white; padding:6px 14px">Institute</th>
                <th style="border: 1px solid white; color:white; padding:6px 14px">Subject 1</th>
                <th style="border: 1px solid white; color:white; padding:6px 14px">Subject 2</th>
                <th style="border: 1px solid white; color:white; padding:6px 14px">Subject 3</th>
                <th style="border: 1px solid white;color:white; padding:6px 14px">Subject 4</th>
                <th style="border: 1px solid white; color:white; padding:6px 14px">Action</th>
        </thead>
        <tbody style="border: 1px solid white;">
            @foreach($courses as $course)
            <tr>
                <td style="color:gray" style="border: 1px solid white;">{{$course->id}}</td>
                <td style="color:gray" style="border: 1px solid white;">{{$course->course_name}}</td>
                <td style="color:gray" style="border: 1px solid white;">{{$course->institute}}</td>
                <td style="color:gray" style="border: 1px solid white;">{{$course->subject_1}}</td>
                <td style="color:gray" style="border: 1px solid white;">{{$course->subject_2}}</td>
                <td style="color:gray" style="border: 1px solid white;">{{$course->subject_3}}</td>
                <td style="color:gray" style="border: 1px solid white;">{{$course->subject_4}}</td>
                <td>
                    <a href="{{route('course.find',$course->id)}}" style="color:green">Edit</a>
                    <form action="{{route('course.destroy',$course->id)}}"onsubmit="return confirmDelete(event)" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="color:red">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
        </table>
    </div>
</div>
<script>
    function confirmDelete(event){
        event.preventDefault();
        const result=confirm('Are you sure  you want to delete this course?');
        console.log('Confirmation result:',result);

        
        if(result){
            event.target.submit();
             
        }else{
            console.log('Delete cancelled by user');
        }
        //return confirm('Are you sure you want to delete this course?')
        return false;

        
    }
    //Auto hide success messege for successfully deletion
        document.addEventListener('DOMContentLoaded', function() {
            const successMessage = document.querySelector('[style*="background: green"]');

            if(successMessage) {
                setTimeout(()=> {
                    successMessage.style.display = 'none';
                },5000);
            }
        });
</script>

</x-app-layout>