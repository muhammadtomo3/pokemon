<div class="row mb-2">
    <h4 class="col-xs-12 col-sm-6 mt-0">Detail Pokemon</h4>
    <div class="col-xs-12 col-sm-6 ml-auto text-right">
        <form action="" method="get">
            <div class="row">
                <div class="col">
                    <select name="bulan" id="bulan" class="form-control">
                        <option value="" disabled selected>-- Pilih Berat --</option>
                        <option value="Light">ALL</option>
                        <option value="Light">Light</option>
                        <option value="Light">Medium</option>
                        <option value="Light">Heavy</option>
                    </select>
                </div>
                <div class="col ">
                    <button type="submit" class="btn btn-primary btn-fill btn-block">Tampilkan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom">
                <div class="row">
                    <div class="col-xs-12 col-sm-6">
                        <table class="table border-0">
                            <tr>
                                <th class="border-0 py-0">Nama</th>
                                <th class="border-0 py-0">:</th>
                                <th class="border-0 py-0"><?= $karyawan->nama ?></th>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>            
            <div class="card-body">
                <table class="table table-striped table-bordered">
                    <thead>
                        <th>Name</th>
                        <th>Base Experience</th>
                        <th>Weight</th>
                        <th>Stat</th>
                        <th>Ability</th>
                        <th>Image</th>
                    </thead>
                    <tbody>
                        <?php if (!empty($hari)): ?>
<?php else: ?>
    <tr>
        <td colspan="4">Tidak ada data</td>
    </tr>
<?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
