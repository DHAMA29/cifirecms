<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
<style>
.auth-clean-container {
	min-height: 100vh;
	display: flex;
	align-items: center;
	justify-content: center;
	background: #ffffff;
	padding: 20px;
}
.auth-clean-box {
	background: white;
	border: 1px solid #e5e7eb;
	border-radius: 8px;
	padding: 50px 40px;
	max-width: 400px;
	width: 100%;
}
.auth-clean-title {
	font-size: 1.75rem;
	font-weight: 600;
	color: #111827;
	margin-bottom: 10px;
	text-align: center;
	letter-spacing: -0.5px;
}
.auth-clean-subtitle {
	color: #6b7280;
	font-size: 0.9rem;
	text-align: center;
	margin-bottom: 35px;
}
.auth-clean-form .form-group {
	margin-bottom: 20px;
}
.auth-clean-form label {
	font-size: 0.9rem;
	font-weight: 500;
	color: #374151;
	margin-bottom: 8px;
	display: block;
}
.auth-clean-form .form-control {
	height: 44px;
	border: 1px solid #d1d5db;
	border-radius: 6px;
	padding: 0 14px;
	font-size: 0.95rem;
	transition: all 0.2s;
	color: #111827;
}
.auth-clean-form .form-control:focus {
	border-color: #374151;
	box-shadow: 0 0 0 3px rgba(55, 65, 81, 0.05);
	outline: none;
}
.auth-clean-btn {
	height: 44px;
	background: #111827;
	border: none;
	color: white;
	font-weight: 600;
	font-size: 0.95rem;
	border-radius: 6px;
	width: 100%;
	margin-top: 10px;
	transition: all 0.2s;
	cursor: pointer;
}
.auth-clean-btn:hover {
	background: #1f2937;
}
.auth-clean-forgot {
	text-align: center;
	margin-top: 20px;
}
.auth-clean-forgot a {
	color: #4b5563;
	font-size: 0.85rem;
	text-decoration: none;
	transition: color 0.2s;
}
.auth-clean-forgot a:hover {
	color: #111827;
}
</style>
<div class="auth-clean-container">
	<div class="auth-clean-box">
		<h4 class="auth-clean-title">System Kelola Jadwal</h4>
		<p class="auth-clean-subtitle">Masuk untuk melanjutkan</p>
		
		<div class="err"><?= $this->cifire_alert->show('login'); ?></div>
		
		<?=form_open('', 'id="form-login" class="auth-clean-form" autocomplete="off"');?>
			<div class="form-group">
				<label>Username</label>
				<input id="username" type="text" name="<?=$input_uname;?>" class="form-control" placeholder="Masukkan username" maxlength="20" required autofocus/>
			</div>
			<div class="form-group">
				<label>Password</label>
				<input id="password" type="password" name="<?=$input_pwd;?>" class="form-control" placeholder="Masukkan password" required/>
			</div>
			<button type="submit" class="auth-clean-btn">Masuk</button>
			<div class="auth-clean-forgot">
			<a href="<?=admin_url('forgot');?>"><?=lang_line('forgot_password')?>?</a>
			</div>
		<?=form_close();?>
	</div>
</div>