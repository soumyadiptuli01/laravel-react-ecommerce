import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import './css/style.css'
import App from './App.jsx'
import {BrowserRouter} from 'react-router'
import CategoryProvider from './CategoryContext.jsx'
import LoginProvider from './LoginContext.jsx'
import { store } from './redux/store'
import { Provider } from 'react-redux'

createRoot(document.getElementById('root')).render(
	<StrictMode>
		<LoginProvider>
			<Provider store={store}>
				<CategoryProvider>
					<BrowserRouter>
						<App />
					</BrowserRouter>
				</CategoryProvider>
			</Provider>
		</LoginProvider>
	</StrictMode>,
)
