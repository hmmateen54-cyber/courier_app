@include('admin.header')
@include('admin.sidebar')
@include('admin.nav')

<div class="container my-2 w-75">
   <h1 class="text-center my-2 display-6">Add Rider</h1>
   <form action="/upload_rider" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="my-3">
         <input type="text" name="name" placeholder="Enter Rider Name" class="form-control border border-danger" id="">
      </div>
      <div class="my-3">
         <input type="email" name="email" placeholder="Enter Rider Email" class="form-control border border-danger" id="">
      </div>
      <div class="my-3">
         <input type="text" name="phone" placeholder="Enter Rider Phone" class="form-control border border-danger" id="">
      </div>
      <div class="my-3">
         <input type="text" name="address" placeholder="Enter Rider Address" class="form-control border border-danger" id="">
      </div>
      <div class="my-3">
         <input type="file" name="image" class="form-control border border-danger" id="">
      </div>
      <div class="my-3">
         <button class="btn btn-danger">Add Rider</button>
      </div>
   </form>
</div>

@include('admin.links')
@include('admin.footer')