import { createSlice } from '@reduxjs/toolkit'
export const cartSlice = createSlice({
	name: 'cart',
	initialState:{
		items: localStorage.getItem("cart")?JSON.parse(localStorage.getItem("cart")):[]
	},
	reducers:{
		addtocart:(state,action)=>{
			state.items.push(action.payload);
			localStorage.setItem("cart",JSON.stringify(state.items));
		},
		removecart:(state,action)=>{
			state.items = state.items.filter((i)=>i.id!=action.payload);
			localStorage.setItem("cart",JSON.stringify(state.items));
		},
		updatequantity:(state,action)=>{
			const item = state.items.find((i)=>i.id===action.payload.id)
			if(item){
				item.quantity = action.payload.quantity;
			}
			localStorage.setItem("cart",JSON.stringify(state.items));
		},
		removefullcart:(state)=>{
			state.items = [];
			localStorage.removeItem("cart");
		}
	}
})
export const { addtocart, removecart, updatequantity, removefullcart } = cartSlice.actions
export default cartSlice.reducer