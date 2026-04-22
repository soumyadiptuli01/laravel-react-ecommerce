function MyaccoutPage(){
	const name = localStorage.getItem('name');
	return(
		<>
			<div className="account-content">

					<h3>Welcome Back, {name}</h3>

				  </div>
		</>
	)
}
export default MyaccoutPage;