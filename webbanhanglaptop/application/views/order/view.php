<div class="container">
    <div class="card">
        <div class="card-header">
            Danh Sách Đơn Hàng
        </div>
        <?php
        if ($this->session->flashdata('success')) {
        ?>
            <div class="alert alert-success">
                <?php echo $this->session->flashdata('success') ?>
            </div>
        <?php
        } elseif ($this->session->flashdata('error')) {

        ?>
            <div class="alert alert-danger">
                <?php echo $this->session->flashdata('error') ?>
            </div>
        <?php
        }

        ?>
        <div class="card-body">

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Mã Đơn Hàng</th>
                        <th scope="col">Tên Sản Phẩm </th>
                        <th scope="col">Hình Ảnh </th>
                        <th scope="col">Giá Sản Phẩm </th>
                        <th scope="col">Số Lượng </th>
                        <th scope="col">Thành Tiền</th>
                    </tr>
                </thead>

                <?php
                foreach ($orders_details as $key => $od) {
                ?>
                    <tr>
                        <th scope="row"><?php echo $key ?></th>
                        <td><?php echo $od->order_code ?></td>
                        <td><?php echo $od->title ?></td>
                        <td><img src="<?php echo base_url('uploads/sanpham/' . $od->image) ?>" alt="" width="150"
                                height="150"></td>
                        <td><?php echo number_format($od->price, 0, ',', '.'); ?>VND</td?>
                        <td><?php echo $od->qty ?></td>
                        <td>
                            <?php
                            echo number_format($od->qty * $od->price, 0, ',', '.');
                            ?>
                        </td>

                        </td>
                    </tr>
                <?php
                }
                ?>
                <tr>
                    <td>
                        <select name="" id="" class="xylydonhang form-control">
                            <option value=" 0">------Xử Lý Đơn Hàng--------
                            </option>
                            <option value="2">------Đơn Hàng Đã Xử Lý --------
                            </option>
                            <option value="3">Hủy Đơn Hàng</option>
                        </select>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>