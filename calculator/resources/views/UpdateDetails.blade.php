<x-app-layout>
<div>
    <h1  style="color:yellow;">Update</h1>

    <form action="{{route('RegDetail.update',$detail->id)}}" method="POST">
        @csrf
        @method('PATCH')

        <div class="row" style="display:row; color:yellow;">
            <label for="name">Name: </label>
            <input type="text" name="name" id="name" value="{{old('name',$detail->name)}}" style="color:black;">
        </div>
        <div class="row" style="display:row; color:yellow;">
            <label for="bDay">Birth Date: </label>
            <input type="date" name="bDay" id="bDay"  value="{{old('bDay',$detail->bDay->format('Y-m-d'))}}">
        </div>
        <div class="row" style="display:row; color:yellow;">
            <label for="gender">Gender: </label>
            <input type="radio" name="gender" id="gender_male" value="male" {{old('gender',$detail->gender)=='male'?'checked': ''}} required> <span>Male </span>
            <input type="radio" name="gender" id="gender_female" value="female" {{old('gender',$detail->gender)=='female' ? 'checked': ''}} required> <span>Female </span>
        </div>
        <div class="row">
            <label for="age" style="display:row; color:yellow;">Age: </label>
            <input type="number" name="age" id="age" value="{{old('age',$detail->age)}}">
        </div>
        <div class="row" style="display:row; color:yellow;">
            <label for="married">Married: </label>
            <input type="radio" name="married" id="married_yes" value="1" {{old('married',$detail->married)==1? 'checked':''}}><span>Yes</span>
            <input type="radio" name="married" id="married_no"  value="0" {{old('married',$detail->married)==0?'checked':''}}><span>No</span>
        </div>

        <button type="submit" style="color:yellow;">Update</button>
    </form>
</div>
</x-app-layout>