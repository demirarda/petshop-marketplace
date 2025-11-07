/**
 * Ana Navigasyon Yapısı
 * 
 * Stack Navigator + Bottom Tab Navigator
 */

import React from 'react';
import { NavigationContainer } from '@react-navigation/native';
import { createStackNavigator } from '@react-navigation/stack';
import { createBottomTabNavigator } from '@react-navigation/bottom-tabs';
import Icon from 'react-native-vector-icons/MaterialCommunityIcons';

// Screens
import HomeScreen from '../screens/HomeScreen';
import ProductsScreen from '../screens/ProductsScreen';
import AppointmentsScreen from '../screens/AppointmentsScreen';
import LostPetsScreen from '../screens/LostPetsScreen';
import BreedingScreen from '../screens/BreedingScreen';
import AIScreen from '../screens/AIScreen';

const Stack = createStackNavigator();
const Tab = createBottomTabNavigator();

/**
 * Bottom Tab Navigator
 * Ana navigasyon bar
 */
const MainTabs = () => (
  <Tab.Navigator
    screenOptions={{
      headerShown: false,
      tabBarActiveTintColor: '#6366f1',
      tabBarInactiveTintColor: '#9ca3af',
      tabBarStyle: {
        backgroundColor: '#fff',
        borderTopWidth: 1,
        borderTopColor: '#e5e7eb',
        height: 60,
        paddingBottom: 8,
        paddingTop: 8,
      },
      tabBarLabelStyle: {
        fontSize: 12,
        fontWeight: '600',
      },
    }}
  >
    <Tab.Screen
      name="Home"
      component={HomeScreen}
      options={{
        tabBarLabel: 'Ana Sayfa',
        tabBarIcon: ({ color, size }) => (
          <Icon name="home" size={size} color={color} />
        ),
      }}
    />
    <Tab.Screen
      name="Products"
      component={ProductsScreen}
      options={{
        tabBarLabel: 'Satış',
        tabBarIcon: ({ color, size }) => (
          <Icon name="storefront" size={size} color={color} />
        ),
      }}
    />
    <Tab.Screen
      name="AI"
      component={AIScreen}
      options={{
        tabBarLabel: 'AI',
        tabBarIcon: ({ focused }) => (
          <Icon
            name="robot"
            size={28}
            color={focused ? '#6366f1' : '#9ca3af'}
          />
        ),
        tabBarBadge: focused ? undefined : null,
      }}
    />
    <Tab.Screen
      name="LostPets"
      component={LostPetsScreen}
      options={{
        tabBarLabel: 'Kayıp',
        tabBarIcon: ({ color, size }) => (
          <Icon name="magnify" size={size} color={color} />
        ),
      }}
    />
    <Tab.Screen
      name="Breeding"
      component={BreedingScreen}
      options={{
        tabBarLabel: 'Çiftleştirme',
        tabBarIcon: ({ color, size }) => (
          <Icon name="heart" size={size} color={color} />
        ),
      }}
    />
  </Tab.Navigator>
);

/**
 * Ana Navigasyon Container
 */
const AppNavigator = () => {
  return (
    <NavigationContainer>
      <Stack.Navigator
        screenOptions={{
          headerStyle: {
            backgroundColor: '#6366f1',
          },
          headerTintColor: '#fff',
          headerTitleStyle: {
            fontWeight: 'bold',
          },
        }}
      >
        <Stack.Screen
          name="Main"
          component={MainTabs}
          options={{ headerShown: false }}
        />
        
        {/* Stack screens for navigation from tabs */}
        <Stack.Screen
          name="Appointments"
          component={AppointmentsScreen}
          options={{
            headerShown: true,
            title: 'Veteriner Hizmetleri',
          }}
        />
      </Stack.Navigator>
    </NavigationContainer>
  );
};

export default AppNavigator;

