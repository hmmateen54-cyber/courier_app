@include('admin.header')
@include('admin.sidebar')
@include('admin.nav')

<div class="my-3">
<input type="text" class="form-control" name="" placeholder="Search" id="search">
   <h1 class="text-center display-6 my-2">Decline Order </h1>
   <table class="table table-bordered border border-danger">
      <thead>

         <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Parcel Weight</th>
            <th>Current Address</th>
            <th>Sending Address</th>
            <th>Declined Rider</th>
            <th>Status</th>
         </tr>
      </thead>
      <tbody>

         @foreach($decline as $r)
         <tr>
            <td>{{$r->id}}</td>
            <td>{{$r->S_name}}</td>
            <td>{{$r->S_email}}</td>
            <td>{{$r->parcel_weight}}</td>
            <td>{{$r->current_address}}</td>
            <td>{{$r->sending_address}}</td>
            <td>{{$r->approvedRider}}</td>
            <td>{{$r->status}}</td>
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