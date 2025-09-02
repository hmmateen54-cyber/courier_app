@include('rider.header')
@include('rider.sidebar')
@include('rider.navbar')

<div class="my-3">
   <h1 class="text-center display-6 my-2">Pending Orders </h1>
   
      <input class="form-control bg-dark border-0" id="search" type="search" placeholder="Search">
   
   <table class="table table-bordered border border-danger">
      <thead>
         <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>parcel_weight</th>
            <th>current_address</th>
            <th>sending_address</th>
            <th>status</th>
            <th>Action</th>
         </tr>
      </thead>
      <tbody>
         @foreach($order as $o)
         <tr>
            <td>{{$o->id}}</td>
            <td>{{$o->S_name}}</td>
            <td>{{$o->S_email}}</td>
            <td>{{$o->parcel_weight}}</td>
            <td>{{$o->current_address}}</td>
            <td>{{$o->sending_address}}</td>
            <td>{{$o->status}}</td>

            <td><a class="btn btn-danger btn-sm" href="{{url('/dec_req' , $o->id)}}">decline</a>
               <a href="{{url('/app_req' , $o->id)}}" class="btn btn-danger btn-sm href="">approved</a></td>
         </tr>
         @endforeach

      </tbody>
   </table>
</div>

@include('rider.links')
@include('rider.footer')
<script src=" https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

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