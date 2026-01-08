const navbar = document.getElementById('navbar');
const darkBtn = document.getElementById('darkBtn');
const lightBtn = document.getElementById('lightBtn');

darkBtn.onclick = () => {
  // ubah body
  document.body.style.backgroundColor = "black";
  document.body.style.color = "white";

  // ubah navbar
  navbar.style.setProperty('background-color', 'black', 'important');
  navbar.style.setProperty('color', 'white', 'important');

  // ubah teks di navbar (link, tombol)
  navbar.querySelectorAll('a, button').forEach(el => {
    el.style.color = 'white';
  });

  // ubah semua card
  document.querySelectorAll('.card').forEach(card => {
    card.style.backgroundColor = "#1e1e1e";
    card.style.color = "white";
    card.style.border = "1px solid #444";
  });

  //ubah table
  document.querySelectorAll('.table').forEach(t => {
    t.style.backgroundColor = '#2b2b2b';
    t.style.color = 'white';
    t.style.borderColor = '#555';
  });
  document.querySelectorAll('th, td').forEach(td => {
    td.style.borderColor = '#555';
  });
};

lightBtn.onclick = () => {
  // ubah body
  document.body.style.backgroundColor = "white";
  document.body.style.color = "black";

  // ubah navbar
  navbar.style.setProperty('background-color', 'white', 'important');
  navbar.style.setProperty('color', 'black', 'important');

  // ubah teks di navbar
  navbar.querySelectorAll('a, button').forEach(el => {
    el.style.color = 'black';
  });

  // ubah semua card kembali terang
  document.querySelectorAll('.card').forEach(card => {
    card.style.backgroundColor = "white";
    card.style.color = "black";
    card.style.border = "1px solid #ddd";
  });

  // ubah semua tabel
  document.querySelectorAll('.table').forEach(t => {
    t.style.backgroundColor = 'white';
    t.style.color = 'black';
    t.style.borderColor = '#ddd';
  });
  document.querySelectorAll('th, td').forEach(td => {
    td.style.borderColor = '#ddd';
  });
};

// darkmode selesai


window.setTimeout(tampilwaktu, 1000);
function tampilwaktu(){
    var waktu = new Date();
    var bulan = waktu.getMonth() + 1;

    setTimeout(tampilwaktu, 1000);
    document.getElementById("tanggal").innerHTML = 
        waktu.getDate() + "/" + bulan + "/" + waktu.getFullYear();
    document.getElementById("jam").innerHTML =
    waktu.getHours() + ":" + waktu.getMinutes() + ":" + waktu.getSeconds();
}

tampilwaktu();


