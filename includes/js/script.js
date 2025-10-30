document.addEventListener('click', function(e){
    if(e.target.matches('.add-to-cart')){
        const id = e.target.dataset.id;
        fetch('cart.php', {
            method: 'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body: 'action=add&id_product='+id+'&quantity=1'
        }).then(r=>r.text()).then(res=>{
            alert('Produk berhasil ditambahkan ke keranjang!');
            location.reload();
        });
    }
});