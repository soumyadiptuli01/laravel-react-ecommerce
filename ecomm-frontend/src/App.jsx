import Layout from './components/Layout'
import AccountLayout from './components/AccountLayout'
import Home from './components/Home'
import CategoryPage from './components/CategoryPage'
import ProductDetails from './components/ProductDetails'
import Cart from './components/Cart'
import SearchOrder from './components/SearchOrder'
import Checkout from './components/Checkout'
import MyTest from './components/MyTest'
import LoginRegistration from './components/LoginRegistration'
import MyaccoutPage from './components/MyaccoutPage'
import Profile from './components/Profile'
import MyOrder from './components/MyOrder'
import {Routes, Route, Navigate} from 'react-router'
import {useContext} from 'react'
import {CategoryContext} from './CategoryContext.jsx';
import {LoginContext} from './LoginContext.jsx';
import {useSelector} from 'react-redux';
function App() {
	const cats = useContext(CategoryContext);
	const cartData = useSelector((state)=>state.cart.items);
	const { loggedIn, setLoggedIn } = useContext(LoginContext);
  return (
    <>
		<Layout>
			<Routes>
				<Route path="/" element={<Home />} />
				<Route path="/test" element={<MyTest />} />
				<Route path="/product/:id" element={<ProductDetails />} />
				{
					cats.length>0 ? cats.map((cat,index)=>(
						<Route path="/category/:id" element={<CategoryPage />} />
					))
					:
					null
				}
				<Route path="/cart" element={<Cart />} />
				<Route path="/checkout" element={cartData.length > 0 ? <Checkout /> : <Navigate to="/"/>} />
				<Route path="/searchorder" element={<SearchOrder />} />
				
				<Route path="/login-register" element={loggedIn ? <AccountLayout><MyaccoutPage /></AccountLayout> : <LoginRegistration />} />
				<Route path="/account" element={loggedIn ? <AccountLayout><MyaccoutPage /></AccountLayout> : <Navigate to="/login-register"/>} />
				<Route path="/account/profile" element={loggedIn ? <AccountLayout><Profile /></AccountLayout> : <Navigate to="/login-register"/>} />
				<Route path="/account/myorder" element={loggedIn ? <AccountLayout><MyOrder /></AccountLayout> : <Navigate to="/login-register"/>} />
			</Routes>
		</Layout>
    </>
  )
}

export default App
