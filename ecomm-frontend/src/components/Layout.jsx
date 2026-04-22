import {NavLink, Link} from 'react-router'
import {useContext} from 'react'
import {CategoryContext} from '../CategoryContext.jsx';
import {LoginContext} from '../LoginContext.jsx';
import { useSelector } from 'react-redux'
function Layout({children, loggedin}){
	const cats = useContext(CategoryContext);
	const cartData = useSelector((state)=>state.cart.items);
	const { loggedIn, setLoggedIn } = useContext(LoginContext);
	return(
		<>
			<header>
		  <h1><Link to="/" style={{'color': '#fff','textDecoration': 'none'}}>MyShop</Link></h1>
		  <nav>
			<NavLink to="/">Home</NavLink>
			{
				cats.length > 0 ? cats.map((cat,index)=>(
					<NavLink to={`/category/${cat.id}`} key={index}>{cat.title}</NavLink>
				))
				:
				null
			}
			<NavLink to="/searchorder">Search</NavLink>
			{
				loggedIn?
					<NavLink to="/account">My account</NavLink>
				:
					<NavLink to="/login-register">Login</NavLink>
			}
			{/*<NavLink to="/account">My account</NavLink>
				
			<NavLink to="/login-register">Login</NavLink>*/}
			
			
			
			<NavLink to="/cart">Cart 
			{ cartData.length > 0 ?
				<span className="cart-count">{cartData.length}</span>
			:
				<span className="cart-count">{cartData.length}</span>
			}
			</NavLink>
			
		  </nav>
		</header>

		{children}

		<footer>
		  <p>© 2026 MyShop. All Rights Reserved.</p>
		</footer>
		</>
	)
}
export default Layout