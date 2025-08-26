<?php  if($title == 'Rules'){ ?>
    <!-- Modal Detail -->
    <div class="modal fade" id="detailer" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document" style="width:75%; max-width:1980px;">
                <div class="modal-content">
                    <div class="modal-header" style="display:block;">
                        <center><b>
                            <h4 class="modal-title" id="exampleModalLabel">Data Detail Rules</h4> </b></center>    
                    </div>
                    <form action="" method="post">
                    <div class="modal-body"> 
                        <div class="table-responsive" style="max-height:300px;">
                            <table id="data-detail" class="table table-bordered table-striped table" width="100%">
                                <thead >
                                    <tr>
                                        <th style="text-align:center;">No</th>
                                        <th style="text-align:center;">Gejala</th>
                                        <th style="text-align:center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody style="text-align:center; vertical-align: middle;">
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="reset" class="btn btn-danger" data-toggle="modal" data-dismiss="modal" data-target="#compose"><i class="fa fa-close"></i> Close</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    <!-- End Modal Detail-->
    <!-- ============ MODAL DATA RULES =============== -->
    <div class="modal fade" id="detailer-editor" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                <div class="modal-header" style="display:block;">
                    <center><b>
                    <h4 class="modal-title" id="exampleModalLabel">Edit Data Rules</h4></b></center>    
                </div>
                <div class="modal-body"> 
                    <div class="form-group">
                        <label>Kode</label>
                        <input type="text" name="kode" class="form-control" disabled>
                        <input type="text" id="id_rule" hidden name="identity" class="form-control">
                    </div>
                    <div class="form-group" id="">
                        <label>Gejala</label>
                        <select id="newgejala" name="gejala" class="form-control">
                        <option value="0" disabled selected>---- Pilih Gejala -----</option>
                        </select>
                    </div>
                    <button type="reset" class="btn btn-danger" data-toggle="modal" data-dismiss="modal" data-target="#detailer"><i class="fa fa-times"></i> Tutup</button>
                    <button type="button" class="btn btn-primary btn-simpan-detailer">Simpan</button>
                </div>
                </div>
                </div>
            </div>
    <!--- END MODAL DATA RULES--->
    <!-- ============ MODAL DATA RULES =============== -->
        <div class="modal fade" id="compose" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                <div class="modal-header" style="display:block;">
                    <center><b>
                    <h4 class="modal-title" id="exampleModalLabel">Tambah Data Rules</h4></b></center>    
                </div>
                <form action="" method="post" id="compose-form">
                <div class="modal-body"> 
                    <div class="form-group">
                        <label>Kode</label>
                        <input type="text" name="kode" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Penyakit</label>
                        <select name="penyakit" class="form-control">
                        <option value="0" disabled selected>---- Pilih Penyakit -----</option>
                        </select>
                    </div>
                    <div class="form-group" id="listed">
                        <label>Gejala</label>
                        <button type="button" class="btn btn-primary form-control btn-detailer">Open List Gejala</button>
                    </div>
                    <div class="form-group" id="nonlisted">
                        <label>Gejala</label>
                        <select name="gejala" class="form-control">
                        <option value="0" disabled selected>---- Pilih Gejala -----</option>
                        </select>
                    </div>
                    <button type="reset" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
                </div>
                </form>
                </div>
                </div>
            </div>
        </div>
    <!--- END MODAL DATA RULES--->
<?php } ?>

<?php  if($title == 'Gejala'){ ?>
    <!-- ============ MODAL DATA GEJALA =============== -->
        <div class="modal fade" id="compose" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                <div class="modal-header" style="display:block;">
                    <center><b>
                    <h4 class="modal-title" id="exampleModalLabel">Tambah Data Gejala</h4></b></center>    
                </div>
                <form action="" method="post" id="compose-form">
                <div class="modal-body"> 
                    <div class="form-group">
                        <label>Kode</label>
                        <input type="text" name="kode" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Nilai</label>
                        <input type="number" step="0.01" name="nilai" class="form-control">
                    </div>
                    <button type="reset" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
                </div>
                </form>
                </div>
                </div>
            </div>
        </div>
    <!--- END MODAL DATA GEJALA--->
<?php } ?>
<?php  if($title == 'Penyakit'){ ?>
    <!-- Modal Detail -->
        <div class="modal fade" id="detailer" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document" style="width:85%;max-width:1980px;">
                <div class="modal-content">
                    <div class="modal-header" style="display:block;">
                        <center><b>
                            <h4 class="modal-title" id="exampleModalLabel">Data Detail Penyakit</h4> </b></center>    
                    </div>
                    <form action="" method="post">
                    <div class="modal-body"> 
                        <div class="table-responsive">
                            <table id="data-detail" class="table table-bordered table-striped table" width="100%">
                                <thead >
                                    <tr>
                                        <th style="text-align:center;">Penyakit</th>
                                        <th style="text-align:center;">Solusi</th>
                                        <th style="text-align:center;">Fungsi</th>
                                    </tr>
                                </thead>
                                <tbody style="text-align:center; vertical-align: middle;">
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="reset" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    <!-- End Modal Detail-->
    <!-- ============ MODAL DATA PENYAKIT =============== -->
        <div class="modal fade" id="compose" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                <div class="modal-header" style="display:block;">
                    <center><b>
                    <h4 class="modal-title" id="exampleModalLabel">Tambah Data Penyakit</h4></b></center>    
                </div>
                <form action="" method="POST" id="compose-form" enctype="multipart/form-data">
                <div class="modal-body"> 
                    <div class="form-group">
                        <label>Kode</label>
                        <input type="text" name="kode" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Solusi</label>
                        <textarea name="solusi" class="form-control" cols="10" rows="5"></textarea>
                            
                    </div>
                    <div class="form-group">
                        <label>Fungsi</label>
                        <textarea name="fungsi" class="form-control" cols="10" rows="5"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Foto</label>
                        <input type="file" accept="image/jpeg" name="userfile" class="form-control">
                    </div>
                    <button type="reset" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
                </div>
                </form>
                </div>
                </div>
            </div>
        </div>
    <!--- END MODAL DATA PENYAKIT--->
<?php } ?>