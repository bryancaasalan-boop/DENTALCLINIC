
function dhUpdateDescription(k) {
 const input = document.getElementById('dh-'+k);
 const value = input.value.trim();
 const match = Object.keys(dhCodeNames[k]).find(c=>c.toLowerCase()===value.toLowerCase());
 const description = document.getElementById('dh-desc-'+k);
 description.textContent = match ? dhCodeNames[k][match] : (value ? 'Invalid code' : '');
 input.setCustomValidity(value && !match ? 'Enter a valid dental code.' : '');
 if(match) input.value=match;
}
for(const k of ['condition','restoration','operation']) document.getElementById('dh-'+k).addEventListener('input',()=>dhUpdateDescription(k));
document.querySelectorAll('.dh-tooth').forEach(b=>b.addEventListener('click',()=>{const r=JSON.parse(b.dataset.record);document.getElementById('dh-title').textContent='Tooth '+b.dataset.tooth;document.getElementById('dh-number').value=b.dataset.tooth;for(const k of ['condition','restoration','operation'])document.getElementById('dh-'+k).value=r[k+'_code']||'';document.getElementById('dh-notes').value=r.notes||'';for(const k of ['condition','restoration','operation']) dhUpdateDescription(k);document.getElementById('dh-dialog').showModal();}));document.getElementById('dh-close').onclick=()=>document.getElementById('dh-dialog').close();