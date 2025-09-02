@include('admin.header')
@include('admin.sidebar')
@include('admin.nav')

<div class="my-3">
<input type="text" class="form-control" name="" placeholder="Search" id="search">
   <h1 class="display-6 text-center">All Users</h1>
   <table class="table table-bordered border border-danger">
      <thead>
         <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Image</th>
            <th>Usertype</th>
            <th>Actions</th>
         </tr>
      </thead>
      <tbody>
         @foreach($users as $u)
         <tr>
            <td>{{$u->id}}</td>
            <td>{{$u->name}}</td>
            <td>{{$u->email}}</td>
            <td>{{$u->phone}}</td>
            <td>{{$u->address}}</td>
            <td><img style="height:50px" src="{{url('./riderimage' , $u->image)}}" alt=""></td>
            <td>
               @if($u->usertype == '0')
               User
               @elseif($u->usertype == '1')
               Auther
               @else
               Admin
               @endif
            </td>
            <td><a onclick="return confirm('are you sure You want to delete this')" href="{{url('./delete_rider' , $u->id)}}" class="btn btn-primary btn-sm">delete</a>
               <a href="{{url('./edit_rider' , $u->id)}}" class="btn btn-primary btn-sm">edit</a>
            </td>
         </tr>
         @endforeach

      </tbody>
   </table>
</div>

@include('admin.links')
@include('admin.footer')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
   $(document).ready(function() {
      $('#search').on('keyup', function() {
         let inp = $('#search').val().toUpperCase();
         $('table tbody tr').filter(function() {
            $(this).toggle($(this).text().toUpperCase().indexOf(inp) > -1)
         })
      })
   })
</script>