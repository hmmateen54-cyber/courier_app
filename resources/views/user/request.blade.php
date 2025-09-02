<section>

   <div class="container">
      <div class="row justify-content-center">
         <div class="col-md-6 col-lg-5 col-xl-4"><img src="/usertheme/public/assets/img/illustrations/callback.png" alt="..." />
            <h5 class="text-danger">REQUEST A CALLBACK</h5>
            <h2>We will contact in the shortest time.</h2>
            <p class="text-muted">Monday to Friday, 9am-5pm.</p>
         </div>
         <div class="col-md-6 col-lg-5 col-xl-4">
            <form action="/request_order" method="post" class="row">
               @csrf
               <div class="mb-3">
                  <label class="form-label visually-hidden" for="inputName">Name</label>
                  <input class="form-control form-quriar-control" id="inputName" type="text" name="s_name" placeholder="Name" />
               </div>

               <div class="mb-3">
                  <input class="form-control form-quriar-control" id="parcel_weight" type="text" name="parcel_weight" placeholder="Parcel Weight" />
               </div>

               <div class="mb-3">
                  <input class="form-control form-quriar-control" id="current_address" type="text" name="current_address" placeholder="Address where You live" />
               </div>


               <div class="mb-3">
                  <input class="form-control form-quriar-control" id="sending_address" type="text" name="sending_address" placeholder="Address where You send" />
               </div>
               @if(Auth::id())
               <div class="d-grid">
                  <button class="btn btn-primary">Send Message<i class="fas fa-paper-plane ms-2"></i></button>
               </div>
               @else
               <div class="d-grid">
                  <a href="login" class="btn btn-primary" type="submit">Please Authenticate<i class="fas fa-paper-plane ms-2"></i></a>
               </div>
               @endif

            </form>
         </div>
      </div>
   </div>
   <!-- end of .container-->

</section>
<section id="findUs">

   <div class="container">
      <div class="row justify-content-center">
         <div class="col-md-8 col-lg-5 mb-6 text-center">
            <h5 class="text-danger">FIND US</h5>
            <h2>Access us easily</h2>
         </div>
         <div class="col-12">
            <div class="card card-span rounded-2 mb-3">
               <div class="row">
                  <div class="col-md-6 col-lg-7 d-flex"><img class="w-100 fit-cover rounded-md-start rounded-top rounded-md-top-0" src="/usertheme/public/assets/img/gallery/map.svg" alt="map" /></div>
                  <div class="col-md-6 col-lg-5 d-flex flex-center">
                     <div class="card-body">
                        <h5>Contact with us</h5>
                        <p class="text-700 my-4"> <i class="fas fa-map-marker-alt text-warning me-3"></i><span>2277 Lorem Ave, San Diego, CA 22553</span></p>
                        <p><i class="fas fa-phone-alt text-warning me-3"></i><span class="text-700">Monday - Friday: 10 am - 10pm<br /><span class="ps-4">Sunday: 11 am - 9pm </span></span></p>
                        <p><i class="fas fa-envelope text-warning me-3"> </i><a class="text-700" href="mailto:vctung@outlook.com"> info@quriarbox.com</a></p>
                        <ul class="list-unstyled list-inline mt-5">
                           <li class="list-inline-item"><a class="text-decoration-none" href="#!"><i class="fab fa-facebook-square fs-2"></i></a></li>
                           <li class="list-inline-item"><a class="text-decoration-none" href="#!"><i class="fab fa-instagram-square fs-2"></i></a></li>
                           <li class="list-inline-item"><a class="text-decoration-none" href="#!"><i class="fab fa-twitter-square fs-2"></i></a></li>
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
            <div class="text-center">
               <button class="btn btn-primary px-5" type="submit"><i class="fas fa-phone-alt me-2"></i><a class="text-light" href="tel:123-456789">Call us to delivery 123-456789</a></button>
            </div>
         </div>
      </div>
   </div>
   <!-- end of .container-->

</section>