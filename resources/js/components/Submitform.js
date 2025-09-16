import React, { useState } from 'react';
import axios from 'axios';

const SubmitForm = () => {
    const [formData, setFormData] = useState({
        first_name: '',
        last_name: '',
        age: ''
    });
    const [message, setMessage] = useState('');
    const [isError, setIsError] = useState(false);
    const [isLoading, setIsLoading] = useState(false);

    const handleChange = (e) => {
        const { name, value } = e.target;
        setFormData(prevState => ({
            ...prevState,
            [name]: value
        }));
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setIsLoading(true);
        setMessage('');
        setIsError(false);

        try {
            // Set up CSRF token for axios
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (token) {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
            }

            const response = await axios.post('/api/profiles', {
                ...formData,
                age: parseInt(formData.age, 10) // Ensure age is sent as integer
            });
            
            setMessage(response.data.message);
            // Reset form on successful submission
            setFormData({
                first_name: '',
                last_name: '',
                age: ''
            });
            
            // Redirect to profiles page after 2 seconds
            setTimeout(() => {
                window.location.href = '/profiles';
            }, 2000);
        } catch (error) {
            setIsError(true);
            if (error.response) {
                // The request was made and the server responded with a status code
                // that falls out of the range of 2xx
                setMessage(error.response.data.message || 'An error occurred');
                console.error('Error response:', error.response.data);
            } else if (error.request) {
                // The request was made but no response was received
                setMessage('No response from server. Please try again later.');
                console.error('No response received:', error.request);
            } else {
                // Something happened in setting up the request that triggered an Error
                setMessage('Error: ' + error.message);
                console.error('Request setup error:', error.message);
            }
        } finally {
            setIsLoading(false);
        }
    };

    return (
        <div className="container mt-5">
            <div className="row justify-content-center">
                <div className="col-md-6">
                    <div className="card">
                        <div className="card-header">
                            <h3 className="text-center">Profile Submission</h3>
                        </div>
                        <div className="card-body">
                            {message && (
                                <div className={`alert ${isError ? 'alert-danger' : 'alert-success'}`}>
                                    {message}
                                </div>
                            )}
                            
                            <form onSubmit={handleSubmit}>
                                <div className="mb-3">
                                    <label htmlFor="first_name" className="form-label">First Name</label>
                                    <input
                                        type="text"
                                        className="form-control"
                                        id="first_name"
                                        name="first_name"
                                        value={formData.first_name}
                                        onChange={handleChange}
                                        required
                                    />
                                </div>
                                
                                <div className="mb-3">
                                    <label htmlFor="last_name" className="form-label">Last Name</label>
                                    <input
                                        type="text"
                                        className="form-control"
                                        id="last_name"
                                        name="last_name"
                                        value={formData.last_name}
                                        onChange={handleChange}
                                        required
                                    />
                                </div>
                                
                                <div className="mb-3">
                                    <label htmlFor="age" className="form-label">Age</label>
                                    <input
                                        type="number"
                                        className="form-control"
                                        id="age"
                                        name="age"
                                        min="1"
                                        value={formData.age}
                                        onChange={handleChange}
                                        required
                                    />
                                </div>
                                
                                <div className="d-grid">
                                    <button 
                                        type="submit" 
                                        className="btn btn-primary"
                                        disabled={isLoading}
                                    >
                                        {isLoading ? 'Submitting...' : 'Submit'}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default SubmitForm;
