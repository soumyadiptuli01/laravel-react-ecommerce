import {useState, useEffect} from 'react'
function Profile(){
	const userid = localStorage.getItem("id");
	const[data,setData]=useState({});
	const[btn,setBtn]=useState("");
	const[name,setName]=useState();
	const[password,setPassword]=useState("");
	const[phone,setPhone]=useState("");
	const[address,setAddress]=useState("");
	const[city,setCity]=useState("");
	const[state,setState]=useState("");
	const[zip,setZip]=useState("");
	
	const getDetails =async()=>{
		let response = await fetch(`http://127.0.0.1:8000/api/v1/getuser/${userid}`);
		response = await response.json();
		setData(response);
		if(response.customerdetail != null){
			setBtn('Update');
		} else {
			setBtn('Add');
		}
		setName(response.name);
		setPassword("");
		setPhone(response.customerdetail != null ? response.customerdetail.phone : "");
		setAddress(response.customerdetail != null ? response.customerdetail.address : "");
		setCity(response.customerdetail != null ? response.customerdetail.city : "");
		setState(response.customerdetail != null ? response.customerdetail.state : "");
		setZip(response.customerdetail != null ? response.customerdetail.zip : "");
	}
	useEffect(()=>{
		getDetails();
	},[])
	
	
	const handleUpdate=async(e)=>{
		e.preventDefault();
		let response = await fetch(`http://127.0.0.1:8000/api/v1/updateuser/${userid}`,{
			'method':'Put',
			'body':JSON.stringify({name:name,password:password,phone:phone,address:address,city:city,state:state,zip:zip,action:btn}),
			'headers':{'Content-type':'application/json'}
		});
		response = await response.json();
		alert(response.message);
	}
	
	const handleAdd=async(e)=>{
		e.preventDefault();
		let response = await fetch(`http://127.0.0.1:8000/api/v1/updateuser/${userid}`,{
			'method':'Put',
			'body':JSON.stringify({name:name,password:password,phone:phone,address:address,city:city,state:state,zip:zip,action:btn}),
			'headers':{'Content-type':'application/json'}
		});
		response = await response.json();
		alert(response.message);
	}
	
	return(
		<>
			<form className="profileform">
			<div className="profile-form">
			<h3>Update Profile</h3>
				<div className="form-row">
				<div className="form-group">
				  <label>Full Name</label>
				  <input type="text" placeholder="Enter your name" value={name} onChange={(e)=>setName(e.target.value)} />
				</div>

				<div className="form-group">
				  <label>Email</label>
				  <input type="email" placeholder="Enter your email" value={data.email} disabled />
				</div>
			  </div>

			  <div className="form-row">
				

				<div className="form-group">
				  <label>New Password</label>
				  <input type="password" onChange={(e)=>setPassword(e.target.value)} />
				</div>
			  </div>

			
			</div>
			
			<div className="profile-form">
			<h3>&nbsp;</h3>
			

			  <div className="form-row">
				<div className="form-group">
				  <label>Phone</label>
				  <input type="text" placeholder="Enter phone number" value={phone} onChange={(e)=>setPhone(e.target.value)} />
				</div>
				
				<div className="form-group">
				  <label>Address</label>
				  <input type="text" placeholder="Enter your address" value={address} onChange={(e)=>setAddress(e.target.value)} />
				</div>

				<div className="form-group">
				  <label>City</label>
				  <input type="text" placeholder="Enter your city" value={city} onChange={(e)=>setCity(e.target.value)} />
				</div>
			  </div>

			  <div className="form-row">
				<div className="form-group">
				  <label>State</label>
				  <input type="text" placeholder="Enter phone state" value={state} onChange={(e)=>setState(e.target.value)} />
				</div>

				<div className="form-group">
				  <label>Zip Code</label>
				  <input type="text" placeholder="Enter zip code" value={zip} onChange={(e)=>setZip(e.target.value)} />
				</div>
			  </div>
			  <button onClick={btn=='Update'? handleUpdate : handleAdd } className="btn">{btn}</button>

			
			</div>
			</form>
		</>
	)
}
export default Profile;