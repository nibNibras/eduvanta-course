//CARDS
function nextCard() {
  const container = document.getElementById('card-container');
  container.scrollBy({ left: 300, behavior: 'smooth' });
}

function prevCard() {
  const container = document.getElementById('card-container');
  container.scrollBy({ left: -300, behavior: 'smooth' });
}