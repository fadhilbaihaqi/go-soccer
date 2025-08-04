@extends('layouts.main')
@section('title', 'Fixtures')
@section('slider')
    <!--Main Slider Start-->
    <div class="inner-banner-header wf100">
        <h1 data-generated="Fixtures">Confirmation Checkout</h1>
        <div class="gt-breadcrumbs">
            <ul>
                <li> <a href="#" class="active"> <i class="fas fa-home"></i> Home </a> </li>
                <li> <a href="#"> <?= $title; ?> </a> </li>
            </ul>
        </div>
    </div>
    <!--Main Slider Start-->
@endsection

@section('content')


<div class="solidbg wf100 bg-main-front-custom">
    <!--Shop Detials Page Start-->
    <div class="shop-details wf100 p80 bg-main-front-custom">
      <div class="container">
        <div class="row">
          <div class="col-lg-6">
            <div class="shop-images">
              <ul class="gallery">
                <li>
                    <img src="{{ asset('storage/' . $turnamen->qris_foto) }}" alt="QRIS">
                    <p>Scan QRIS di sini</p>
                {{-- <li><img src="images/pro-large.jpg" alt=""></li>
                <li><img src="images/pro-large.jpg" alt=""></li>
                <li><img src="images/pro-large.jpg" alt=""></li> --}}
              </ul>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="pro-summery">
                <h1><?= ucwords($turnamen->nama_turnamen); ?></h1>
                {{-- <p class="rating"><a href="#"><i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star"></i></a> 4.8/5.0</p> --}}
                <p class="price"><ins><?= "Rp " .$turnamen->biaya; ?></ins></p>
                <p> <?= $turnamen->deskripsi; ?></p>
        
                <p class="in-stock">Nomer Rekening: <strong><u><?= $turnamen->no_rekening ?? "-" ?></u></strong></p>
                <p class="in-stock">Atas Nama: <strong><u><?= strtoupper($turnamen->atas_nama) ?? "-" ?></u></strong></p>
            </div>
            <form class="tablelist-form" autocomplete="off" 
            action="{{ route('turnamen.turnamen_bayar_end_store', ['id' => $turnamen->id]) }}" method="POST"
                enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="foto" class="form-label">Upload Bukti Transfer</label>
                            <input type="file" accept=".jpg,.png,.jpeg" id="foto" name="foto"
                                class="form-control" required/>
                            <div class="invalid-feedback">Foto wajib diisi</div>
                        </div>
                    </div>
                </div>
        
                <div class="hstack gap-2 justify-content-end">
                    <button type="submit" class="btn btn-success text-center" id="payment-btn">Selesaikan Pembayaran</button>
                  </div>
                </form>
                <div style="margin-top: 8px">
                  <form id="cancel-form" action="{{ route('turnamen.turnamen_batal', ['id' => $turnamen->id]) }}" method="POST">
                      @csrf
                      <button type="submit" class="btn btn-danger text-center">Batalkan Pendaftaran</button>
                  </form>
                </div>
        </div>


          
          <div class="row">
            <div class="col-md-12">
              <div class="product-tabs">
                <nav>
                  <div class="nav nav-tabs" id="nav-tab" role="tablist"> <a class="nav-item nav-link active" id="nav-one-tab" data-toggle="tab" href="#nav-one" role="tab" aria-controls="nav-one" aria-selected="true">Description Turnamen</a> 
                    </div>
                </nav>
                <div class="tab-content" id="nav-tabContent">
                  <div class="tab-pane fade show active" id="nav-one" role="tabpanel" aria-labelledby="nav-one-tab">
                    <p> <?= $turnamen->deskripsi; ?></p>
                    <p>~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
      </div>
    </div>
    <!--Shop Detials Page End-->
  </div>

  {{-- <script>
    document.getElementById('payment-cancel-form').addEventListener('submit', function (event) {
        var fotoInput = document.getElementById('foto');
        
        if (document.activeElement.id === 'payment-btn' && fotoInput.value === '') {
            event.preventDefault();
            alert('Mohon unggah bukti transfer.');
        }
    });
</script> --}}

@endsection
