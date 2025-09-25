	<section id="form">
		<!--form-->
		<div class="container">
			<div class="row">
				<div class="col-sm-4 col-sm-offset-1">
					<div class="login-form">
						<!--login form-->
						<h2>Login to your account</h2>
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

						<form action="<?php echo base_url('login-customer') ?>" method="post">
							<input type="email" placeholder="email" name="email" />
							<?php echo form_error('email'); ?>

							<input type="password" placeholder="password" name="password" />
							<?php echo form_error('password'); ?>

							<button type="submit" class="btn btn-default">Login</button>
						</form>
					</div>
					<!--/login form-->
				</div>
				<div class="col-sm-1">
					<h2 class="or">OR</h2>
				</div>
				<div class="col-sm-4">
					<div class="signup-form">
						<!--sign up form-->
						<h2>Đăng Ký Tài KhoảnKhoản</h2>
						<form action="<?php echo base_url('dang-ky') ?>" method="post">
							<input type="text" placeholder="Name" name="name" />
							<?php echo form_error('name'); ?>
							<input type="text" placeholder="Phone" name="phone" />
							<?php echo form_error('phone'); ?>
							<input type="text" placeholder="Address" name="address" />
							<?php echo form_error('address'); ?>
							<input type="email" placeholder="Email Address" name="email" />
							<?php echo form_error('email'); ?>
							<input type="password" placeholder="Password" name="password" />
							<?php echo form_error('password'); ?>
							<button type="submit" class="btn btn-default">Signup</button>
						</form>
					</div>
					<!--/sign up form-->
				</div>
			</div>
		</div>
	</section>
	<!--/form-->