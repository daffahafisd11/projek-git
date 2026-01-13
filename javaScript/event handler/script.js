const tombol = document.getElementById (`tombolKu`);

tombol.addEventListener (`click`, function (event){
    console.log(event);


    console.log(`jenis event; `, event.type);
    console.log(`elemen yang di klik; `, event.target);
    console.log(`kordinat X mouse; `, event.clientX);
    console.log(`koordinat Y mouse; `, event.clientY);

    event.preventDefault();
});