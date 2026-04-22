import {useSelector, useDispatch} from 'react-redux'
import {removefullcart} from '../redux/features/cart/cartSlice.jsx'
import {useState, useEffect} from 'react'
function Checkout(){
	const cartData = useSelector((state)=>state.cart.items);
	const allTotal = cartData.reduce((sum,val)=>{ return sum+(val.price*val.quantity)},0);
	const[shippingCost,setShippingCost]=useState(0);
	const[shipping,setShipping]=useState("");
	const[fullName,setFullName]=useState("");
	const[email,setEmail]=useState("");
	const[phone,setPhone]=useState("");
	const[address,setAddress]=useState("");
	const[city,setCity]=useState("");
	const[zip,setZip]=useState("");
	const[payment,setPayment]=useState("");
	const userid = localStorage.getItem("id")?localStorage.getItem("id"):"";
	const handleShipping=(e)=>{
		if(e.target.value!='0'){
			setShipping(e.target.selectedOptions[0].text);
			setShippingCost(Number(e.target.value));
		}else{
			setShipping("");
			setShippingCost(0);
		}
	}
	const dispatch = useDispatch();
	const handleSubmit=async()=>{
		let response = await fetch("http://127.0.0.1:8000/api/v1/addorder",{
			'method':'Post',
			'body':JSON.stringify({'total':allTotal, 'fullname':fullName, 'email':email, 'phone':phone, 'address':address, 'city':city, 'zipcode':zip, 'shipping_charge':shippingCost, 'delivery':payment, 'orderItems':cartData, 'userid':userid}),
			'headers':{'Content-Type':'Application/json'}
		});
		response = await response.json();
		if(response.status == true){
			dispatch(removefullcart());
			alert(response.message);
		}
	}
	if(localStorage.getItem('id')){
		const getUser=async()=>{
				let response = await fetch(`http://127.0.0.1:8000/api/v1/getuser/${userid}`);
				response = await response.json();
				setFullName(response.name);
				setEmail(response.email);
				setPhone(response.customerdetail.phone);
				setAddress(response.customerdetail.address);
				setCity(response.customerdetail.city);
				setZip(response.customerdetail.zip);
		}
		useEffect(()=>{
			getUser();
		},[])
	}
	return(
		<>
			<div className="container">

			  <h2 style={{'marginBottom':'20px'}}>Checkout</h2>

			  <div className="checkout-wrapper">
				<div className="checkout-form">
				  <h3>Billing Details</h3>

				  <input type="text" placeholder="Full Name" value={fullName} onChange={(e)=>setFullName(e.target.value)} />
				  <input type="email" placeholder="Email Address" value={email} onChange={(e)=>setEmail(e.target.value)} />
				  <input type="text" placeholder="Phone Number" value={phone} onChange={(e)=>setPhone(e.target.value)} />
				  <input type="text" placeholder="Address" value={address} onChange={(e)=>setAddress(e.target.value)} />
				  <input type="text" placeholder="City" value={city} onChange={(e)=>setCity(e.target.value)} />
				  <input type="text" placeholder="ZIP Code" value={zip} onChange={(e)=>setZip(e.target.value)} />
				  <select onChange={handleShipping}>
					<option value="0">---Shipping---</option>
					<option value="25">Flat Shipping1(Delivery in 3 days)</option>
					<option value="30">Flat Shipping2(Delivery in 2 days)</option>
					</select>
				  <select onChange={(e)=>setPayment(e.target.value)}>
					<option>---Payment---</option>
					<option value="cash_on_delivery">Cash on Delivery</option>
					</select>

				  <button onClick={handleSubmit} className="btn" style={{'width':'100%', 'textAlign':'center'}}>Place Order</button>
				</div>
				<div className="cart-summary">
				  <h3>Your Order</h3>
				  {
					cartData.map((data)=>(
						<div className="cart-item" key={data.id}>
							<span>{data.title} × {data.quantity}</span>
							<span>${data.price}</span>
						  </div>
					))  
				  }
				  {
					  shipping!='' && shippingCost!='' ?
						<div className="cart-item">
						<span>{shipping}</span>
						<span>${shippingCost}</span>
					  </div>
					  :
					  null
				  }
				  

				  <hr />

				  <div className="cart-item total">
					<span>Total</span>
					<span>${(allTotal+shippingCost).toFixed(2)}</span>
				  </div>

				</div>

			  </div>

			</div>
		</>
	)
}
export default Checkout