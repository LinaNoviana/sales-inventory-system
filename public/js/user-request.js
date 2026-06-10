// 1. FUNGSI ISI DATA MODAL (Dipanggil saat klik mata)
function fillData(company, pic, email, phone, address, npwp_path) {
    const elCompany = document.getElementById('modal-company');
    const elPic = document.getElementById('modal-pic');
    const elEmail = document.getElementById('modal-email');
    const elPhone = document.getElementById('modal-phone');
    const elAddress = document.getElementById('modal-address');
    const elNpwp = document.getElementById('modal-npwp');

    if (elCompany) elCompany.innerText = company;
    if (elPic) elPic.innerText = pic;
    if (elEmail) elEmail.innerText = email;
    if (elPhone) elPhone.innerText = phone;
    if (elAddress) elAddress.innerText = address;

    if (elNpwp) {
        if (npwp_path) {
            elNpwp.href = npwp_path;
            elNpwp.style.display = 'inline-block';
        } else {
            elNpwp.style.display = 'none';
        }
    }
}