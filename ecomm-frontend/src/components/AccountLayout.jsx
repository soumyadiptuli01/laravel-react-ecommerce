import {NavLink, useNavigate} from 'react-router'
import {LoginContext} from '../LoginContext.jsx';
import {useContext} from 'react';
function AccountLayout({children}){
	const token = localStorage.getItem('token');
	const { loggedIn, setLoggedIn } = useContext(LoginContext);
	const navigate = useNavigate();
	const handleLogout=async()=>{
		let response = await fetch("http://127.0.0.1:8000/api/v1/logout",{
			'headers':{'Authorization':`Bearer ${token}`,"Content-Type": "application/json"}
		});
		response = await response.json();
		if(response.status == true){
			alert(response.message);
			localStorage.removeItem("name");
			localStorage.removeItem("email");
			localStorage.removeItem("role");
			localStorage.removeItem("token");
			localStorage.removeItem("id");
			setLoggedIn(false);
		}
	}
	return(
		<>
			<div className="container">
				<h2>My Account</h2>
				<div className="account-wrapper">

				  <div className="account-menu">
					<ul>
					  <li><NavLink to="/account/myorder">Orders</NavLink></li>
					  <li><NavLink to="/account/profile">Update Profile</NavLink></li>
					  <li><NavLink onClick={handleLogout}>Logout</NavLink></li>
					</ul>
				  </div>
				  {children}

				</div>
			</div>
		</>
	)
}
export default AccountLayout;