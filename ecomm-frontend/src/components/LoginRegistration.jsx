import {useState,useContext} from 'react'
import {useNavigate} from 'react-router'
import {LoginContext} from '../LoginContext.jsx';
function LoginRegistration(){
	const[loginEmail,setLoginEmail]=useState("");
	const[loginPassword,setLoginPassword]=useState("");
	
	const[regName,setRegName]=useState("");
	const[regEmail,setRegEmail]=useState("");
	const[regPassword,setRegPassword]=useState("");
	
	const navigate=useNavigate();
	const { loggedIn, setLoggedIn } = useContext(LoginContext);
	
	const handleLogin=async(e)=>{
		e.preventDefault();
		let response = await fetch("http://127.0.0.1:8000/api/v1/login",{
			'method':'Post',
			'body':JSON.stringify({'email':loginEmail, 'password':loginPassword}),
			'headers':{'Content-Type':'Application/json'}
		})
		response = await response.json();
		if(response.status==true){
			alert(response.message);
			localStorage.setItem("name",response.name);
			localStorage.setItem("email",response.email);
			localStorage.setItem("role",response.role);
			localStorage.setItem("token",response.token);
			localStorage.setItem("id",response.id);
			setLoggedIn(true)
			navigate("/account");
		} else {
			alert(response.message);
		}
	}
	
	const handleRegistration=async(e)=>{
		e.preventDefault();
		let response = await fetch("http://127.0.0.1:8000/api/v1/register",{
			'method':'Post',
			'body':JSON.stringify({'name':regName, 'email':regEmail, 'password':regPassword}),
			'headers':{'Content-Type':'Application/json'}
		});
		response = await response.json();
		if(response.status == true){
			alert(response.message);
			setRegName("");
			setRegEmail("");
			setRegPassword("");
		} else {
			alert(response.message);
		}
	}
	return(
		<>
			<div className="container">
				<h2>Customer Account</h2>

				<div className="auth-container">
				  <div className="auth-box">
					<h3>Login</h3>

					<form>
					  <input type="email" placeholder="Email Address" onChange={(e)=>setLoginEmail(e.target.value)} />

					  <input type="password" placeholder="Password" onChange={(e)=>setLoginPassword(e.target.value)} />

					  <button onClick={handleLogin} className="btn">Login</button>
					</form>
				  </div>
				  
				  <div className="auth-box">
					<h3>Register</h3>

					<form>
					  <input type="text" placeholder="Full Name" value={regName} onChange={(e)=>setRegName(e.target.value)} />

					  <input type="email" placeholder="Email Address" value={regEmail} onChange={(e)=>setRegEmail(e.target.value)} />

					  <input type="password" placeholder="Password" value={regPassword} onChange={(e)=>setRegPassword(e.target.value)} />

					  <button onClick={handleRegistration} className="btn">Register</button>
					</form>
				  </div>

				</div>
			</div>
		</>
	)
}
export default LoginRegistration;