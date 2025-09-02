@include('admin.header')
@include('admin.sidebar')
@include('admin.nav')

<div class="container my-2 w-75">
   <h1 class="text-center my-2 display-6">Edit Rider</h1>

   <form action="{{url('/update_rider' , $edit->id)}}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="my-3">
         <input type="text" value="{{$edit->name}}" name="name" placeholder="Enter Rider Name" class="form-control border border-danger" id="">
      </div>
      <div class="my-3">
         <input type="email" value="{{$edit->email}}" name="email" placeholder="Enter Rider Email" class="form-control border border-danger" id="">
      </div>
      <div class="my-3">
         <input type="text" value="{{$edit->phone}}" name="phone" placeholder="Enter Rider Phone" class="form-control border border-danger" id="">
      </div>
      <div class="my-3">
         <input type="text" value="{{$edit->address}}" name="address" placeholder="Enter Rider Address" class="form-control border border-danger" id="">
      </div>
      <div class="my-3">
         <label for="">Old image</label>
         <img style="height: 100px;" src="{{url('/riderimage' , $edit->image)}}" alt="">
      </div>
      <div class="my-3">
         <label for="">New image</label>
         <input type="file" value="" name="image" class="form-control border border-danger" id="">
      </div>

      <div class="my-3">
         <button class="btn btn-danger">Update Rider</button>
      </div>
   </form>
</div>

@include('admin.links')
@include('admin.footer')