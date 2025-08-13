@extends('layouts.dashboard')
@section('container')
    <div class="mb-3">
        <h2>Selamat Datang {{ auth()->user()->name }}</h2>
        <hr>
    </div>
    <div class="row">
        <div class="col-sm-4 mb-4">
          <div class="card text-white bg-primary">
            <div class="card-body">
              <h5 class="card-title"><?php echo date('l, d / m / Y'); ?></h5><hr>
              <p class="card-text">Sistem Counter Target Produksi Berbasis Internet of Thing (IoT)</p>
            </div>
          </div>
        </div>
        <div class="col-sm-3 mb-4">
          <div class="card text-white bg-warning">
            <div class="card-body">
              <h5 class="card-title">Target Produksi / Jam </h5><hr>
              <p class="card-text text-bold">
                <h5>TARGET = 120</h5>
              </p>
            </div>
          </div>
        </div>
        <div class="card border-primary mb-3" style="max-width: 25rem;">
            <div class="card-header">Info Data Monitoring</div>
            <div class="card-body text-primary">
              <p class="card-text">
                Data yang diterima adalah data yang di peroleh pada hari ini.
              </p>
            </div>
          </div>
      </div>

    <div class="row">
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-3">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Monitoring Quantity Target Produksi</h6>
                  </div>
                <div class="card-body">
                    <div class="cart-area">
                        <iframe width="500" height="300" style="border: 1px solid #cccccc;" src="https://thingspeak.com/channels/2561175/charts/1?bgcolor=%23ffffff&color=%23d62020&dynamic=true&results=60&title=Quantity+Terget+Produksi&type=line"></iframe>
                 {{-- <br />source: <a href='https://thingspeak.com/channels/2561175/private_show'>Thingspeak</a> --}}
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="card border-success mb-3" style="max-width: 35rem;">
            <div class="card-header">Pencapaian Target</div>
            <div class="card-body text-success">
              <h5 class="card-title">8 Jam Kerja 120/jam </h5>
              <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
              <div class="total_entry">Total : </div>
            </div>
          </div> --}}
        </div>
    </div>
@endsection