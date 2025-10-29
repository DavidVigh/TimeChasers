<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;">
    <div style="background-color: #1a365d; color: white; padding: 20px; text-align: center;">
        <h1 style="margin: 0; font-size: 24px;">Time Chasers Registration</h1>
    </div>
    
    <div style="padding: 25px; background-color: #f7fafc;">
        <h2 style="color: #2d3748; margin-top: 0;">Welcome to Time Chasers, {{ $user->name }}!</h2>
        
        <p style="color: #4a5568; line-height: 1.6;">Your account has been successfully created. Here are your details:</p>
        
        <div style="background-color: white; border: 1px solid #e2e8f0; border-radius: 4px; padding: 15px; margin: 15px 0;">
            <p style="margin: 5px 0; color: #2d3748;"><strong>Email:</strong> {{ $user->email }}</p>
            <p style="margin: 5px 0; color: #2d3748;"><strong>Registration Date:</strong> {{ $user->created_at->format('F j, Y') }}</p>
        </div>
        
        <p style="color: #4a5568; line-height: 1;">If you have any questions, please contact our support team.</p>
    </div>
    
    <div style="background-color: #edf2f7; padding: 15px; text-align: center; font-size: 12px; color: #718096;">
        <p style="margin: 0;">© {{ date('Y') }} Time Chasers. All rights reserved.</p>
    </div>
</div>