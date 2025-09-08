<?php
    include('koneksi.php');
    $panggil_query = "select * from barang";
    $hasil_query = mysqli_query($koneksi, $panggil_query);
?>
<!-- Main Content -->
<div id="content">

    <!-- Topbar -->
    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

        <!-- Sidebar Toggle (Topbar) -->
        <form class="form-inline">
            <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                <i class="fa fa-bars"></i>
            </button>
        </form>

        <!-- Topbar Search -->
        <form
            class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
            <div class="input-group">
                <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                    aria-label="Search" aria-describedby="basic-addon2">
                <div class="input-group-append">
                    <button class="btn btn-success" type="button">
                        <i class="fas fa-search fa-sm"></i>
                    </button>
                </div>
            </div>
        </form>

    </nav>
    <!-- End of Topbar -->

    <!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="row">
            <div class="col-md-11">
                <h1 class="h3 mb-2 text-gray-800">Barang</h1>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-success" data-toggle="modal" data-target="#createBarang"> Tambah </button><br><br> 
            </div>
        </div>
        
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success">Barang</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Satuan</th>
                                <th>Harga Beli</th>
                                <th>Harga Jual</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        
                        <tbody>
                        <?php
                            if(mysqli_num_rows($hasil_query)>0) 
                            {
                                while($isi = mysqli_fetch_assoc($hasil_query))
                                {
                                ?>
                                    <tr>
                                        <td><?php echo $isi['kodebr'] ?></td>
                                        <td><?php echo $isi['namabr'] ?></td>
                                        <td><?php echo $isi['satuan'] ?></td>
                                        <td><?php echo $isi['hargabeli'] ?></td>
                                        <td><?php echo $isi['hargajual'] ?></td>
                                        <td><a href="tambahBrg.php?kodebr=<?php echo $isi['kodebr'] ?>"><button>U</button></a></td>
                                        <td></td>
                                    </tr>
                                <?php
                                }
                            }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        
    </div>
    <!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

<!-- Tambah Data Modal -->
<div class="modal fade" id="createBarang" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Tambah Barang</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <!-- Modal body -->
        <div class="modal-body">
            <label>Kode</label>
            <input type="text" class="form-control" id="kode" name="kode"><br>

            <label>Nama</label>
            <input type="text" class="form-control" id="nama" name="nama"><br>

            <label>Satuan</label>
            <input type="text" class="form-control" id="satuan" name="satuan"><br>

            <label>Harga</label>
            <input type="number" class="form-control" id="harga" name="harga"><br>
        </div>

        <!-- Modal footer -->
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" data-dismiss="modal">Save</button>
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>

      </div>
    </div>
  </div>
  <!-- Akhir Tambah Data Modal -->


  <!-- View Data Modal -->
<div class="modal fade" id="viewBarang" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Ubah Barang</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <!-- Modal body -->
        <div class="modal-body">
            <label>Kode</label>
            <input type="text" class="form-control" id="kode" name="kode" value="A01" readonly><br>

            <label>Nama</label>
            <input type="text" class="form-control" id="nama" name="nama" value="Ram1"><br>

            <label>Satuan</label>
            <input type="text" class="form-control" id="satuan" name="satuan" value="Pcs"><br>

            <label>Harga</label>
            <input type="number" class="form-control" id="harga" name="harga" value="1000"><br>
        </div>

        <!-- Modal footer -->
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" data-dismiss="modal">Update</button>
            <button type="button" class="btn btn-danger" data-dismiss="modal">Delete</button>
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>

      </div>
    </div>
  </div>

  <script>
    var table;
    $(document).ready(function ()
    {
        table = $("#dataTable").DataTable
            ({
                "ordering": true,
                "autoWidth": true,
                "lengthChange": true,
            }); 
        });
  </script>