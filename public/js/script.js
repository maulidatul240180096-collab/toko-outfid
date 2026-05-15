console.log("SCRIPT PRODUK JALAN");

function tambah(id) {

fetch('/cart/add/' + id, {
    method: 'POST',
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    }
})
.then(res => res.json())
.then(data => {

    let count = document.getElementById("cart-count");

    let total = 0;
    Object.values(data).forEach(item => {
        total += item.qty;
    });

    count.innerText = total;

    showNotif("Masuk keranjang");

});

}
function showNotif(pesan) {

    let notif = document.getElementById("notifikasi");

    if (!notif) return;

    notif.innerText = pesan;

    notif.classList.add("notif");

    notif.style.display = "block";

    setTimeout(() => {

        notif.style.display = "none";

        notif.innerText = "";

        notif.classList.remove("notif");

    }, 3000);
}


function toggleDetail(id) {

    let box = document.getElementById("detail-" + id);

    if (box.style.display === "block") {

        box.style.display = "none";

    } else {

        document.querySelectorAll(".detail-box").forEach(item => {
            item.style.display = "none";
        });

        box.style.display = "block";
    }
}

function filterKategori(kategori) {

    let cards = document.querySelectorAll(".card");

    cards.forEach(card => {

        let dataKategori = card.dataset.kategori.toLowerCase();

        if (kategori === "semua") {

            card.style.display = "";

        } else if (dataKategori === kategori.toLowerCase()) {

            card.style.display = "";

        } else {

            card.style.display = "none";
        }

    });
}

function cariProduk() {

    let input = document.getElementById("search").value.toLowerCase();

    let cards = document.querySelectorAll(".card");

    cards.forEach(card => {

        let nama = card.querySelector("h3").innerText.toLowerCase();

        if (nama.includes(input)) {

            card.style.display = "block";

        } else {

            card.style.display = "none";
        }

    });
}

window.tambah = tambah;
window.filterKategori = filterKategori;
window.cariProduk = cariProduk;





