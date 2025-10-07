
<x-app-layout>
    <div>
   <h1 style="color:Yellow; font-style: bold; font-size:35px; font-weight:600; margin-bottom:14px; text-align:center;">Regetration Details</h1>

   <div class="reg-table" style="">
        <table style="color:white; border:1px solid white; padding:8px;">
            <thead >
                <th style="color:white; border:1px solid white; padding:8px;">ID</th>
                <th style="color:white; border:1px solid white; padding:8px;">Name</th>
                <th style="color:white; border:1px solid white; padding:8px;">Birth Day</th>
                <th style="color:white; border:1px solid white; padding:8px;">Gender</th>
                <th style="color:white; border:1px solid white; padding:8px;">Age</th>
                <th style="color:white; border:1px solid white; padding:8px;">Married</th>
                <th style="color:white; border:1px solid white; padding:8px;">Action</th>
            </thead>
            <tbody>
                @foreach($details as $reg)
               <tr>
                <td style="color:gray">{{$reg->id}}</td>
                <td style="color:gray">{{$reg->name}}</td>
                <td style="color:gray">{{$reg->bDay}}</td>
                <td style="color:gray">{{$reg->gender}}</td>
                <td style="color:gray">{{$reg->age}}</td>
                <td style="color:gray">{{$reg->married}}</td>
                <td>
                    <a href="{{route('findDet',$reg->id)}}" style="color:gray; background-color:green;padding:4px;margin:2px;">Edit</a>
                   <form action="{{route('RegDetail.destroy',$reg->id)}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="color:gray; background-color:red;padding:4px;margin:2px;">Delete</button>
                   </form>
                </td>
               </tr>
               @endforeach
            </tbody>
        </table>
   </div>
</div>
</x-app-layout>

