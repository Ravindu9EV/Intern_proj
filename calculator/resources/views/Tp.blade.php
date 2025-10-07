<div>
    <div >
   <form method="post" action="{{ route('calculator.add')}}">
    @csrf
    <div class="row" style="display:row">
    <input type="number" name="val_1" id="val_1">+
   <input type="number" name="val_2" id="val_2">
    =
    <input type="text" name='result' id='result' value="{{session('result')}}" readonly>
   
   <button type="submit">Add</button>
   </div>
   </form>
</div>

    <h2>Test</h2>

    <form action="{{route('tp.')}}"></form>
</div>
