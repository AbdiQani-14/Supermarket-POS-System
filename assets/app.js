document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-table-search]').forEach(input => input.addEventListener('input', () => {
    const table = document.querySelector('.searchable'); if (!table) return;
    table.querySelectorAll('tr:not(:first-child)').forEach(row => row.hidden = !row.innerText.toLowerCase().includes(input.value.toLowerCase()));
  }));
  const grid=document.getElementById('productGrid');
  if(grid){
    let cart={}; const items=document.getElementById('cartItems'), totalEl=document.getElementById('cartTotal');
    function render(){let total=0;items.innerHTML='';Object.values(cart).forEach(p=>{total+=p.price*p.qty;const row=document.createElement('div');row.className='cart-row';row.innerHTML=`<div><strong>${escapeHtml(p.name)}</strong><small>${p.qty} × $${p.price.toFixed(2)}</small></div><div><button type="button" data-minus="${p.id}">−</button> ${p.qty} <button type="button" data-plus="${p.id}">+</button> <button type="button" class="danger" data-remove="${p.id}">×</button></div>`;items.appendChild(row);});if(!Object.keys(cart).length)items.textContent='No products added yet.';totalEl.textContent='$'+total.toFixed(2);}
    function add(id){const b=grid.querySelector(`[data-id="${id}"]`),p=window.POS_PRODUCTS.find(x=>Number(x.id)===Number(id));if(!p)return;if((cart[id]?.qty||0)>=Number(p.quantity))return alert('Not enough stock');if(!cart[id])cart[id]={id:Number(id),name:p.name,price:Number(p.price),qty:0};cart[id].qty++;render();}
    grid.addEventListener('click',e=>{const b=e.target.closest('[data-id]');if(b)add(b.dataset.id);});
    items.addEventListener('click',e=>{const t=e.target;if(t.dataset.plus){const id=t.dataset.plus;add(id);}if(t.dataset.minus){const p=cart[t.dataset.minus];p.qty--;if(p.qty<=0)delete cart[t.dataset.minus];render();}if(t.dataset.remove){delete cart[t.dataset.remove];render();}});
    document.getElementById('productSearch').addEventListener('input',e=>{const q=e.target.value.toLowerCase();grid.querySelectorAll('.product-tile').forEach(b=>b.hidden=!(b.dataset.name.toLowerCase().includes(q)||b.dataset.barcode.toLowerCase().includes(q)));});
    document.getElementById('checkoutForm').addEventListener('submit',e=>{if(!Object.keys(cart).length){e.preventDefault();alert('Add products first.');return;}document.getElementById('cartData').value=JSON.stringify(Object.values(cart));document.getElementById('customerData').value=document.getElementById('customer').value;document.getElementById('paymentData').value=document.getElementById('payment').value;});
  }
});
function escapeHtml(s){return String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
