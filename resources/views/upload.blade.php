<div>
    <h1>Upload file</h1>
    <form action="/upload" method="post" enctype="multipart/form-data">
    @csrf
    <input type="file" name="myfile">
    <button>Upload file</button>
</form>
@if(session('image'))
    <br>
    <img src="{{ asset('storage/uploads/' . session('image')) }}" width="200">
@endif
</div>
