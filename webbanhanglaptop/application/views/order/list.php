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
                        <th scope="col">Tên</th>
                        <th scope="col">Số Điện Thoại</th>
                        <th scope="col">Địa Chỉ</th>
                        <th scope="col">Tình Trạng</th>
                        <th scope="col">Quản Lý</th>
                    </tr>
                </thead>

                <?php
                foreach ($order as $key => $od) {
                ?>
                <tr>
                    <th scope="row"><?php echo $key ?></th>
                    <td><?php echo $od->order_code ?></td>
                    <td><?php echo $od->name ?></td>
                    <td><?php echo $od->phone ?></td>
                    <td><?php echo $od->address ?></td>
                    <td><?php echo $od->status ?></td>


                    <td>
                        <?php
                            if ($od->status == 1) {
                                echo '<span class="text text-primary">Đang Chờ Xử Lý</span>  ';
                            } elseif ($od->status == 2) {
                                echo '<span class="text text-success">Đã Xử Lý</span>  ';
                            } else {
                                echo '<span class="text text-danger">Đã Hủy</span>  ';
                            }

                            ?>
                    </td>
                    <td><a onclick="return confirm('Bạn chắc chắn muốn xóa cái này?')"
                            href="<?php echo base_url('order/delete/' . $od->order_code) ?>"
                            class="btn btn-danger">Xóa</a>
                        <a href="<?php echo base_url('order/view/' . $od->order_code) ?>"
                            class="btn btn-warning">View</a>
                    </td>
                </tr>
                <?php
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>