export default function handler(req, res) {
  // Only allow POST requests
  if (req.method !== 'POST') {
    return res.status(405).json({ error: 'Method not allowed' });
  }

  // Extract form data
  const { firstName, lastName, email, password } = req.body;

  // Validation errors array
  const errors = [];

  // Validate First Name
  if (!firstName || firstName.trim() === '') {
    errors.push('First Name is required');
  }

  // Validate Last Name
  if (!lastName || lastName.trim() === '') {
    errors.push('Last Name is required');
  }

  // Validate Email
  if (!email || email.trim() === '') {
    errors.push('Email is required');
  } else if (!isValidEmail(email)) {
    errors.push('Please enter a valid email address');
  }

  // Validate Password
  if (!password || password === '') {
    errors.push('Password is required');
  } else if (password.length < 8) {
    errors.push('Password must be at least 8 characters long');
  }

  // If there are validation errors, return them
  if (errors.length > 0) {
    return res.status(400).json({ 
      success: false, 
      errors: errors 
    });
  }

  // If validation passes, return success
  res.status(200).json({ 
    success: true, 
    message: 'Registration successful!',
    data: {
      name: `${firstName} ${lastName}`,
      email: email
    }
  });
}

// Email validation helper function
function isValidEmail(email) {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailRegex.test(email);
}
