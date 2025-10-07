<x-app-layout>
<div>
    <h1  style="color:yellow;">Register</h1>

    <form action="{{route('RegDetail.store')}}" method="POST">
        @csrf
        <div class="row" style="display:row; color:yellow;">
            <label for="name">Name: </label>
            <input type="text" name="name" id="name">
        </div>
        <div class="row" style="display:row; color:yellow;">
            <label for="bDay">Birth Date: </label>
            <input type="date" name="bDay" id="bDay">
        </div>
        <div class="row" style="display:row; color:yellow;">
            <label for="gender">Gender: </label>
            <input type="radio" name="gender" id="gender_male" value="male" required> <span>Male </span>
            <input type="radio" name="gender" id="gender_female" value="female" required> <span>Female </span>
        </div>
        <div class="row">
            <label for="age" style="display:row; color:yellow;">Age: </label>
            <input type="number" name="age" id="age">
        </div>
        <div class="row" style="display:row; color:yellow;">
            <label for="married">Married: </label>
            <input type="radio" name="married" id="married_yes" value="1"><span>Yes</span>
            <input type="radio" name="married" id="married_no"  value="0"><span>No</span>
        </div>

        <button type="submit" style="color:yellow;">Submit</button>
    </form>
</div>
</x-app-layout>