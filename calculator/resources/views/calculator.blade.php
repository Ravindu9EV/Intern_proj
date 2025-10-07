
<!-- <x-app-layout> -->
<!-- Adding form -->
<div >
   <form method="post" action="{{ route('calculator.add')}}">
    @csrf
    <div class="row" style="display:row">
    <input type="number" name="val_1" id="val_1">+
   <input type="number" name="val_2" id="val_2">
    =
    <input type="text" name='result' id='result' value="{{session('result')}}" readonly>
   
   <button type="submit" style="color:yellow;">Add</button>
   </div>
   </form>
</div>


<!-- Substraction form -->
<div >
   <form method="post" action="{{ route('calculator.sub')}}">
    @csrf
    <div class="row" style="display:row">
    <input type="number" name="val_1" id="val_1">-
   <input type="number" name="val_2" id="val_2">
    =
    <input type="text" name='result' id='result2' value="{{session('sub_result')}}" readonly>
   
   <button type="submit" style="color:yellow;">Sub</button>
   </div>
   </form>
</div>


<!-- Multification form -->
<div >
   <form method="post" action="{{ route('calculator.mul')}}">
    @csrf
    <div class="row" style="display:row">
    <input type="number" name="val_1" id="val_1">*
   <input type="number" name="val_2" id="val_2">
    =
    <input type="text" name='result' id='result2' value="{{session('mul_result')}}" readonly>
   
   <button type="submit" style="color:yellow;">Mul</button>
   </div>
   </form>
</div>


<!-- Devision form -->

<div >
   <form method="post" action="{{ route('calculator.dev')}}">
    @csrf
    <div class="row" style="display:row">
    <input type="number" name="val_1" id="val_1">/
   <input type="number" name="val_2" id="val_2">
    =
    <input type="text" name='result' id='result2' value="{{session('dev_result')}}" readonly>
   
   <button type="submit" style="color:yellow;">Devision</button>
   </div>
   </form>
</div>

<!-- Pre form -->

<div >
   <form method="post" action="{{ route('calculator.pre')}}">
    @csrf
    <div class="row" style="display:row">
    <input type="number" name="val_1" id="val_1">%
   <input type="number" name="val_2" id="val_2">
    =
    <input type="text" name='result' id='result' value="{{session('pre_result')}}" readonly>
   
   <button type="submit" style="color:yellow;">%</button>
   </div>
   </form>
</div>

<!-- Single form for all calculation -->

 <div >
   <form method="post" action="{{ route('calculator.calculate')}}">
    @csrf
    <div class="row" style="display:row">
    <input type="number" name="val_1" id="val_1" value="{{session('val_1')}}">
    <select name="operation" id="operation">
        <option value="+">+</option>
         <option value="-">-</option>
          <option value="*">*</option>
           <option value="/">/</option>
    </select>
   <input type="number" name="val_2" id="val_2" value="{{session('val_2')}}">
    =
    <input type="text" name='result' id='result' value="{{session('sw_result')}}" readonly>
   
   <button type="submit" style="color:yellow;">Calculate</button>
   </div>
   </form>
</div> 
<!-- </x-app-layout> -->