<h1><?php echo $title ?></h1>
<table>
	<thead>
		<tr>
			<td>id</td>
			<td>nama</td>
			<td>harga</td>
		</tr>
	</thead>
	<tbody>
		<?php foreach($list_produk as $produk): ?>
		<tr>
			<td><?php echo $produk->id ?></td>
			<td>
				<a href="<?php echo site_url('produk/detail/' . $produk->id) ?>">
				<?php echo $produk->nama ?>
				</a>
			</td>
			<td><?php echo number_format($produk->harga, 0, '', '.') ?></td>
		</tr>
		<?php endforeach; ?>
	</tbody>
</table>
