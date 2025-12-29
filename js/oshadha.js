document.addEventListener('DOMContentLoaded', function() {
  const backToPackagesButton = document.querySelector('button[onclick="location.href=\'package.html\'"]');

  backToPackagesButton.addEventListener('click', function(event) {
    event.preventDefault();
    alert('You are being redirected to the packages page.');
    window.location.href = 'package.html';
  });
});



document.addEventListener('DOMContentLoaded', function() {
  
  const searchButton = document.getElementById('sbtn');
  const searchBox = document.getElementById('searchbox');
  
  
  const packages = document.querySelectorAll('.package');
  
  
  searchButton.addEventListener('click', function(event) {
    event.preventDefault(); 
    
    const query = searchBox.value.toLowerCase().trim();
    
    packages.forEach(function(pkg) {
      const packageName = pkg.querySelector('h3').textContent.toLowerCase();
      
      if (packageName.includes(query) || query === "") {
        pkg.style.display = 'block'; 
      } else {
        pkg.style.display = 'none'; 
      }
    });
  });
  
  
  searchBox.addEventListener('keyup', function(event) {
    if (event.key === 'Enter') {
      searchButton.click();
    }
  });
});
