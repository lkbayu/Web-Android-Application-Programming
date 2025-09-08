<?php
include 'koneksi.php';
$sql = "select * from karyawan";
$hasil =  mysqli_query($conn,$sql);
?>


<body id="page-top">


    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Headings-->
                    
                    <!-- DataTales Example -->
                    <div class="shadow mb-4">
                        <div class="card-header py-3">
                            <div class="row p-3 flex justify-content-between">
                                <h6 class="m-0 font-weight-bold text-primary">Karyawan</h6>
                                    <button 
                                        type="button"
                                        class="btn btn-success" 
                                        id="btnTambahBarang" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalAddBarang"
                                        >Tambah</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nama</th>
                                            <th>Jabatan</th>
                                            <th>Email</th>
                                            <th>Alamat</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody">
<?php                                        
if(mysqli_num_rows($hasil)>0)
{
    while($isi=mysqli_fetch_assoc($hasil))
    {
        echo '<tr><td>';
        echo $isi["id_karyawan"];
        echo '</td><td>';
        echo $isi["nama_karyawan"];
        echo '</td><td>';
        echo $isi["jabatan"];
        echo '</td><td>';
        echo $isi["email"];
        echo '</td><td>';
        echo $isi["alamat"];
        echo '</td><td>';
        echo '<button class="btnUpdateBarang btn btn-success" data-bs-toggle="modal" data-bs-target="#ModalUpdateBarang">U</button>';
        echo '</td></tr>';     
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

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    <!-- Modal Tambah Barang-->
    <div class="modal fade" id="modalAddBarang" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalAddBarang" aria-hidden="true">
        <div  class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
            <h1 class="modal-title fs-5" id="staticBackdropLabel">Tambah Karyawan</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="formBarang">
                    <form target="_blank" method="post" autocomplete="on">
                        
                        <label for="id" class="form-label">id:</label>
                        <input type = "text" id="idkaradd"  class="form-control">
                        
                        <label for="nama" class="form-label">Nama:</label>
                        <input type = "text" id="namakaradd" class="form-control"><br>
                        
                        <label for="jabatan" class="form-label">Jabatan:</label>
                        <input type = "text" id="jabatanadd" class="form-control"><br>
                        
                        <label for="email" class="form-label">Email:</label>
                        <input type = "text" id="emailadd" class="form-control"><br>

                        <label for="alamat" class="form-label">Alamat:</label>
                        <input type = "text" id="teleponadd" class="form-control"><br>
                                            
                    </form>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" data-bs-dismiss="modal" id="save" >Save</button>
                <button type="button" class="btn btn-success" data-bs-dismiss="modal">Close</button>
                
                <!-- <button type="button" class="btn btn-success" data-bs-dismiss="modal" name="save" id="save" >Save</button> -->
            </div>
        </div>
        </div>
    </div>
    <!-- ---------------------------- -->

    <!-- Modal Update Barang-->
    <div class="modal fade" id="ModalUpdateBarang" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div  class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
            <h1 class="modal-title fs-5" id="staticBackdropLabel">Ubah Karyawan</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="formBarang">
                <form action="tugas1tabelbarang.html" target="_blank" method="post" autocomplete="on">
                        <div>
                            <label for="id" class="form-label">id:</label>
                            <input type = "text" id="id_karyawan"  readonly class="form-control">
                        </div>
                        
                        <label for="nama" class="form-label">Nama:</label>
                        <input type = "text" id="nama_karyawan" class="form-control"><br>
                        
                        
                        <label for="jabatan" class="form-label">Jabatan:</label>
                        <input type = "text" id="jabatan" class="form-control"><br>
                        

                        <label for="email" class="form-label">Email:</label>
                        <input type = "text" id="email" class="form-control"><br><br>

                        <label for="alamat" class="form-label">Alamat:</label>
                        <input type = "text" id="alamat" class="form-control"><br><br>
                    
</form>
                </div>
            </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal" id="delete" >Delete</button>
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal" id="update" >Update</button>
                </div>
        </div>
        </div>
    </div>
    <!-- ---------------------------- -->

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/datatables-demo.js"></script>

    <script>
       $(document).ready(function () {
        $('#btnTambahBarang').click(function() {
        console.log('Button clicked!');
        // You can perform additional actions here
      });        
       $('#save').click(function () {
        var kd = $('#idkaradd').val();
        var nm = $('#namakaradd').val();
        var st = $('#jabatanadd').val();
        var hj = $('#emailadd').val();
        var ps = $('#alamatadd').val();
        console.log(kd);
       $.post("simpanKaryawan2.php",{id_karyawan:id,nama_karyawan:nm,jabatan:st,
        email:hb,alamat:hj
        },function(data,status)
       {
         alert("sukses");    
         $('#isihalamann').load("tabelKaryawan2.php");
         
       });
          });


          $('#update').click(function () {
        var kd = $('#id_karyawan').val();
        var nm = $('#nama_karyawan').val();
        var st = $('#jabatan').val();
        var hb = $('#hargabeli').val();
        var hj = $('#hargajual').val();
        var hj2 = $('#hargajual2').val();
        console.log(hj2);

       $.post("ubahKaryawan2.php",{id_karyawan:kd,nama_karyawan:nm,jabatan:st,
        hargabeli:hb,hargajual:hj,hargajual2:hj2
        },function(data,status)
       {
         alert("sukses");    
         $('#isihalamann').load("tabelKaryawan2.php");
       });
          });


        $('#delete').click(function () {
        var kd = $('#id_karyawan').val();
        var nm = $('#nama_karyawan').val();
        var st = $('#jabatan').val();
        var hb = $('#hargabeli').val();
        var hj = $('#hargajual').val();
        console.log(kd);
       $.post("hapusKaryawan2.php",{id_karyawan:kd,nama_karyawan:nm,jabatan:st,
        hargabeli:hb,hargajual:hj
        },function(data,status)
       {
         alert("sukses");    
         $('#isihalamann').load("tabelKaryawan2.php");
       });
          });




          $("#dataTable").on("click", ".btnUpdateBarang", function () {
           // $("#id_karyawan").val("tess");
            let closestTR = $(this).closest("tr").children(0);
			let id_karyawan = closestTR.eq(0).text();
			let nama = closestTR.eq(1).text();
			let jabatan = closestTR.eq(2).text();
			let hargabeli = closestTR.eq(3).text();
            let hargajual = closestTR.eq(4).text();
            let hargabeli2 = closestTR.eq(5).text();
			
			$("#id_karyawan").val(id_karyawan);
			console.log($("#id_karyawan").val());

			// ambil value (id) dari select
			let currentSelect = $(this);
			let id = currentSelect.val();

			$("#nama_karyawan").val(nama);
			$("#jabatan").val(jabatan);
			$("#hargabeli").val(hargabeli);
            $("#hargajual").val(hargajual);
            $("#hargajual2").val(hargabeli2);


        });
        
        
        });
    </script>
</body>