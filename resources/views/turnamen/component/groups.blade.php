<h2 class="mt-2 mb-4">Drawing Group</h2>
<div class="row">
    @forelse ($turnamen->faseGrup as $fg)
    <!--col start-->
    <div class="col-lg-3 col-md-6">
       <div class="group-box">
          <h6>Group {{ $fg->nama_fase }}</h6>
          @forelse ($fg->grupDetail as $gd)
          <ul>
             <li><img src="{{ asset('storage/' . $gd->tim->logo) }}" alt="" width="50">{{ $gd->tim->nama_tim }}</li>
          </ul>
          @empty
          <ul>
                <li>
                    <h5 class="text-center my-5">Waiting for Drawing Group</h5>
                </li>
          </ul>
          @endforelse
       </div>
    </div>
    <!--col end--> 
    @empty
    <div class="col-lg-12 justify-content-center">
        <h1 class="text-center">
            Waiting for Drawing Group
        </h1>
    </div>
    @endforelse
 </div>