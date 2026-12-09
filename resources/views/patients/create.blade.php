@extends('layouts.app')

@section('content')

<div  class="max-w-3xl mx-auto p-6"><br>

   <h1 class="text-4xl md:text-5xl  font-extrabold text-brown-800" style="color: blue; align-items: center; justify-content: center; display: flex; font-size: 32px;" font-family:Times New Roman, Times, serif;>
    ADD PATIENT
</h1>
    <form method="POST" action="{{ route('patients.store') }}"
          class="bg-brown p-6 rounded-23"><br>

        @csrf

        <input type="text"
               name="full_name"
               placeholder="Full Name"
               class="w-full border rounded-lg p-3"style="background-color: blue;">
               <br><br>

        <select name="gender"
                class="w-full border rounded-lg p-3" style="background-color: blue;">

            <option>Male</option>
            <option>Female</option >

        </select>
<br><br>
        <input type="number"
               name="age"
               placeholder="Age"
               class="w-full border rounded-lg p-3" style="background-color: blue;"><br><br>

        <input type="number"
               name="phone"
               placeholder="Phone"
               class="w-full border rounded-lg p-3" style="background-color: blue;"><br><br>
        <input type="number"
               name="National ID"
               placeholder="Natinal ID"
               class="w-full border rounded-lg p-3" style="background-color: blue;"><br><br>
        <input type="text"
               name="Blood Group"
               placeholder="Blood Group"
               class="w-full border rounded-lg p-3" style="background-color: blue;"><br><br>
        <input type="text"
               name="Bed ID"
               placeholder="Bed ID"
               class="w-full border rounded-lg p-3" style="background-color: blue;"><br><br>
        <button class="bg-blue-600 text-white px-6 py-3 rounded-xl" style="align-items: center; justify-content: center; display: flex; font-size: 18px;">
            Save Patient
        </button>

    </form>

</div>

@endsection