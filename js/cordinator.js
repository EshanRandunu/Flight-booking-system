function showProfileCard(cardNumber) {
    document.getElementById('profile-card-1').style.display = 'none';
    document.getElementById('profile-card-2').style.display = 'none';
    
    document.getElementById('dot1').classList.remove('active');
    document.getElementById('dot2').classList.remove('active');
    
    if (cardNumber === 1) {
        document.getElementById('profile-card-1').style.display = 'block';
        document.getElementById('dot1').classList.add('active');
    } else {
        document.getElementById('profile-card-2').style.display = 'block';
        document.getElementById('dot2').classList.add('active');
    }
}
function initializePage() {
    showProfileCard(1);
}
window.onload = initializePage;